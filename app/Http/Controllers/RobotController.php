<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Robot;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RobotController extends Controller
{
    public function index(): View
    {
        $robots         = Robot::latest()->get();
        $totalRobots    = $robots->count();
        $connectedCount = $robots->where('status', 'Connected')->count();
        $dokumens       = Dokumen::latest()->paginate(5);

        return view('admin.dashboard', compact('robots', 'totalRobots', 'connectedCount', 'dokumens'));
    }

    public function store(Request $request): RedirectResponse
    {
        Robot::create($this->validatedData($request));

        return redirect()->route('dashboard')->with('success', 'Perangkat robot berhasil ditambahkan!');
    }

    public function update(Request $request, Robot $robot): RedirectResponse
    {
        $robot->update($this->validatedData($request, $robot));

        return redirect()->route('dashboard')->with('success', 'Data perangkat berhasil diperbarui!');
    }

    public function destroy(Robot $robot): RedirectResponse
    {
        $robot->delete();

        return redirect()->route('dashboard')->with('success', 'Perangkat robot berhasil dihapus!');
    }

    /** Hanya field tervalidasi yang disimpan (mencegah mass assignment dari input liar). */
    private function validatedData(Request $request, ?Robot $robot = null): array
    {
        return $request->validate([
            'name'             => 'required|string|max:255',
            'serial_number'    => 'required|string|max:100|unique:robots,serial_number' . ($robot ? ',' . $robot->id : ''),
            'status'           => 'required|in:Connected,Disconnected,Maintenance',
            'battery_or_power' => 'required|integer|min:0',
            'description'      => 'nullable|string|max:1000',
        ]);
    }
}
