<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Kelola pengguna (khusus Admin): registrasi publik ditutup, akun dibuat oleh Admin. */
class UserController extends Controller
{
    private const ROLES = ['admin', 'guru', 'siswa'];
    private const IMPORT_LIMIT = 60; // bcrypt per akun cukup lambat; batasi agar tidak timeout

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $like = '%' . addcslashes($search, '%_\\') . '%';

        $users = User::query()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('name', 'like', $like)->orWhere('username', 'like', $like)
            ))
            ->orderBy('role')       // admin, guru, siswa (urutan alfabet kebetulan sama)
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash:ascii', 'unique:users,username'],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(self::ROLES)],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
        ]);

        $plain = ($data['password'] ?? null) ?: Str::password(10, symbols: false);
        $user = $this->createUser($data['name'], $data['username'], $data['email'] ?? null, $data['role'], $plain);

        Log::info('Akun dibuat oleh admin', ['by' => $request->user()->id, 'user' => $user->id, 'role' => $user->role]);

        return back()
            ->with('success', "Akun {$user->username} berhasil dibuat.")
            ->with('credentials', [$this->credential($user, $plain)]);
    }

    /** Impor banyak siswa dari CSV: kolom 1 = nama, kolom 2 = username. Password dibuat acak. */
    public function import(Request $request): RedirectResponse
    {
        $request->validate(['csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:512']]);
        set_time_limit(120);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'Berkas CSV tidak dapat dibaca.');
        }

        // Excel versi Indonesia biasanya memakai titik koma sebagai pemisah
        $firstLine = (string) fgets($handle);
        rewind($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $created = [];
        $skipped = [];
        $rowNumber = 0;

        while (($cols = fgetcsv($handle, 2000, $delimiter)) !== false) {
            $rowNumber++;
            if ($cols === [null]) {
                continue; // baris kosong
            }

            $name = trim(ltrim((string) ($cols[0] ?? ''), "\xEF\xBB\xBF")); // buang BOM
            $username = Str::lower(trim((string) ($cols[1] ?? '')));

            if ($rowNumber === 1 && in_array(Str::lower($name), ['nama', 'name'], true)) {
                continue; // baris judul
            }
            if (count($created) >= self::IMPORT_LIMIT) {
                $skipped[] = "Baris {$rowNumber}: melebihi batas " . self::IMPORT_LIMIT . ' akun per impor';
                continue;
            }

            $validator = Validator::make(
                ['name' => $name, 'username' => $username],
                [
                    'name'     => ['required', 'string', 'max:255'],
                    'username' => ['required', 'string', 'max:50', 'alpha_dash:ascii', 'unique:users,username'],
                ]
            );
            if ($validator->fails()) {
                $skipped[] = "Baris {$rowNumber} ({$username}): " . $validator->errors()->first();
                continue;
            }

            $plain = Str::password(10, symbols: false);
            $created[] = $this->credential($this->createUser($name, $username, null, 'siswa', $plain), $plain);
        }
        fclose($handle);

        Log::info('Impor akun siswa', ['by' => $request->user()->id, 'dibuat' => count($created), 'dilewati' => count($skipped)]);

        return back()
            ->with('success', count($created) . ' akun siswa dibuat, ' . count($skipped) . ' baris dilewati.')
            ->with('credentials', $created)
            ->with('import_skipped', $skipped);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $plain = Str::password(10, symbols: false);
        $user->forceFill(['password' => $plain, 'remember_token' => Str::random(60)])->save();

        Log::info('Password direset oleh admin', ['by' => $request->user()->id, 'user' => $user->id]);

        return back()
            ->with('success', "Password {$user->username} direset.")
            ->with('credentials', [$this->credential($user, $plain)]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $data = $request->validate(['role' => ['required', Rule::in(self::ROLES)]]);
        $user->forceFill(['role' => $data['role']])->save();

        Log::info('Peran diubah oleh admin', ['by' => $request->user()->id, 'user' => $user->id, 'role' => $data['role']]);

        return back()->with('success', "Peran {$user->username} diubah menjadi {$data['role']}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $username = $user->username;
        $user->delete();

        Log::info('Akun dihapus oleh admin', ['by' => $request->user()->id, 'username' => $username]);

        return back()->with('success', "Akun {$username} dihapus.");
    }

    private function createUser(string $name, string $username, ?string $email, string $role, string $plain): User
    {
        $user = new User();
        // forceFill: `role` sengaja tidak fillable agar tidak bisa disusupkan lewat input biasa
        $user->forceFill([
            'name'              => $name,
            'username'          => $username,
            'email'             => $email ?: $username . '@robolearn.local',
            'password'          => $plain, // di-hash otomatis oleh cast 'hashed'
            'role'              => $role,
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }

    /** @return array{name:string,username:string,role:string,password:string} */
    private function credential(User $user, string $plain): array
    {
        return ['name' => $user->name, 'username' => $user->username, 'role' => $user->role, 'password' => $plain];
    }
}
