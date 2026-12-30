// Jalankan: npm run test:blocks   (memakai node --test bawaan Node 18+)
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

// package.json proyek bertipe "module", jadi sumber browser dimuat lewat vm (bukan require).
const source = fs.readFileSync(path.join(__dirname, '../../public/js/robolearn-blocks.js'), 'utf8');
const sandbox = { module: { exports: {} }, console };
vm.runInNewContext(source, sandbox);
const { core } = sandbox.module.exports;
const { createBlock, sanitizeProgram, insertBlock, moveBlock, moveBy, removeBlock, findBlock,
        explain, toArduino, run, makeToken, exampleProgram, LIMITS } = core;

// Objek dari vm berbeda realm: bandingkan lewat JSON agar deepEqual tidak menolak prototipe
const plain = (v) => JSON.parse(JSON.stringify(v));

/** io palsu: mencatat urutan kejadian, tanpa menunggu waktu nyata */
function fakeIo(angles) {
    const state = angles || [90, 90, 90, 48];
    const log = [];
    return {
        log, state,
        move: async (s, a) => { state[s] = a; log.push('move:' + s + '=' + a); },
        wait: async (ms) => { log.push('wait:' + ms); },
        get: (s) => state[s],
    };
}

test('createBlock memberi nilai bawaan dan membatasi rentang', () => {
    assert.deepEqual(plain(createBlock('move').args), { servo: 0, angle: 90 });
    assert.equal(createBlock('move', { angle: 999 }).args.angle, 180);
    assert.equal(createBlock('move', { angle: -5 }).args.angle, 0);
    assert.equal(createBlock('move', { servo: 9 }).args.servo, 3);
    assert.equal(createBlock('wait', { seconds: 'abc' }).args.seconds, 1);
    assert.equal(createBlock('wait', { seconds: 99 }).args.seconds, LIMITS.maxWait);
    assert.equal(createBlock('repeat', { times: 0 }).args.times, 1);
    assert.equal(createBlock('repeat', { times: 1000 }).args.times, LIMITS.maxRepeat);
    assert.equal(createBlock('preset', { name: 'rm -rf' }).args.name, 'home');
    assert.equal(createBlock('if', { op: '>=' }).args.op, '>');
    assert.deepEqual(plain(createBlock('repeat').children), []);
    assert.throws(() => createBlock('hack'), /tidak dikenal/);
});

test('sanitizeProgram membuang tipe asing dan membatasi jumlah serta kedalaman', () => {
    const dirty = [
        { type: 'move', args: { servo: 1, angle: 500 } },
        { type: '__proto__', args: {} },
        null, 'teks', 42,
        { type: 'repeat', args: { times: 2 }, children: [{ type: 'wait', args: { seconds: 2 } }, { type: 'eval' }] },
    ];
    const clean = sanitizeProgram(dirty);
    assert.equal(clean.length, 2);
    assert.equal(clean[0].args.angle, 180);
    assert.equal(clean[1].children.length, 1);

    assert.deepEqual(plain(sanitizeProgram('bukan program')), []);
    assert.deepEqual(plain(sanitizeProgram({ blocks: 'x' })), []);

    const many = Array.from({ length: LIMITS.maxBlocks + 30 }, () => ({ type: 'wait' }));
    assert.equal(sanitizeProgram(many).length, LIMITS.maxBlocks);

    let deep = { type: 'forever', children: [] };
    for (let i = 0; i < 10; i += 1) { deep = { type: 'forever', children: [deep] }; }
    assert.ok(core.listDepth(sanitizeProgram([deep])) <= LIMITS.maxDepth);
});

test('insert, hapus, dan pindah blok', () => {
    const p = [];
    const a = createBlock('move'), b = createBlock('wait'), loop = createBlock('repeat');
    assert.ok(insertBlock(p, a, null)); assert.ok(insertBlock(p, b, null)); assert.ok(insertBlock(p, loop, null));
    assert.deepEqual(p.map((x) => x.type), ['move', 'wait', 'repeat']);

    assert.ok(moveBlock(p, a.id, loop.id, 0));                       // masuk ke dalam wadah
    assert.deepEqual(p.map((x) => x.type), ['wait', 'repeat']);
    assert.equal(loop.children[0].id, a.id);

    assert.ok(moveBlock(p, a.id, null, 0));                          // keluar lagi ke posisi awal
    assert.deepEqual(p.map((x) => x.type), ['move', 'wait', 'repeat']);

    assert.ok(moveBy(p, a.id, 1));                                   // naik/turun
    assert.deepEqual(p.map((x) => x.type), ['wait', 'move', 'repeat']);
    assert.equal(moveBy(p, p[0].id, -1), false);                     // sudah paling atas

    assert.ok(removeBlock(p, b.id));
    assert.equal(findBlock(p, b.id), null);
    assert.equal(insertBlock(p, createBlock('wait'), 'tidak-ada'), false);
    assert.equal(insertBlock(p, createBlock('wait'), a.id), false);  // blok biasa bukan wadah
});

test('memindahkan wadah ke dalam dirinya sendiri atau turunannya ditolak', () => {
    const outer = createBlock('repeat'), inner = createBlock('repeat');
    const p = [outer];
    insertBlock(p, inner, outer.id);
    assert.equal(moveBlock(p, outer.id, outer.id, 0), false);
    assert.equal(moveBlock(p, outer.id, inner.id, 0), false);
    assert.equal(p.length, 1);
    assert.equal(outer.children[0].id, inner.id);                    // struktur tidak rusak
});

test('batas kedalaman dan jumlah blok ditegakkan saat insert/move', () => {
    const p = [];
    let container = null;
    for (let i = 0; i < LIMITS.maxDepth - 1; i += 1) {
        const c = createBlock('repeat');
        assert.ok(insertBlock(p, c, container ? container.id : null));
        container = c;
    }
    assert.equal(insertBlock(p, createBlock('repeat'), container.id), false);  // melewati kedalaman maksimum
    assert.ok(insertBlock(p, createBlock('wait'), container.id));              // blok biasa masih boleh

    const q = [];
    for (let i = 0; i < LIMITS.maxBlocks; i += 1) { assert.ok(insertBlock(q, createBlock('wait'), null)); }
    assert.equal(insertBlock(q, createBlock('wait'), null), false);
    assert.equal(core.countBlocks(q), LIMITS.maxBlocks);
});

test('explain memberi penjelasan berurutan dengan kedalaman', () => {
    const loop = createBlock('repeat', { times: 2 });
    const p = [createBlock('move', { servo: 0, angle: 90 }), loop];
    insertBlock(p, createBlock('wait', { seconds: 1 }), loop.id);
    const rows = explain(p);
    assert.equal(rows.length, 3);
    assert.match(rows[0].text, /base bergerak ke 90°/);
    assert.equal(rows[2].depth, 1);
    assert.match(rows[2].text, /Tunggu 1 detik/);
});

test('toArduino: contoh program masuk ke setup()', () => {
    const code = toArduino(exampleProgram());
    assert.match(code, /#include <ESP32Servo.h>/);
    assert.match(code, /moveServo\(0, 90\);/);
    assert.match(code, /moveServo\(1, 45\);/);
    assert.match(code, /delay\(1000\);/);
    assert.match(code, /void loop\(\) \{\n\}/);
    assert.ok(code.indexOf('moveServo(0, 90)') > code.indexOf('void setup()'));
});

test('toArduino: repeat, if, preset, dan forever -> loop()', () => {
    const p = [];
    const rep = createBlock('repeat', { times: 3 }), cond = createBlock('if', { servo: 1, op: '=', value: 45 }), fe = createBlock('forever');
    insertBlock(p, createBlock('preset', { name: 'pick' }), null);
    insertBlock(p, rep, null);
    insertBlock(p, createBlock('move', { servo: 2, angle: 30 }), rep.id);
    insertBlock(p, cond, rep.id);
    insertBlock(p, createBlock('wait', { seconds: 0.5 }), cond.id);
    insertBlock(p, fe, null);
    insertBlock(p, createBlock('move', { servo: 3, angle: 10 }), fe.id);
    insertBlock(p, createBlock('wait', { seconds: 1 }), null);       // setelah forever: diabaikan

    const code = toArduino(p);
    assert.match(code, /for \(int i1 = 0; i1 < 3; i1\+\+\) \{/);
    assert.match(code, /if \(angles\[1\] == 45\) \{/);
    assert.match(code, /delay\(500\);/);
    assert.match(code, /moveServo\(1, 120\);/);                       // preset pick
    const loopBody = code.slice(code.indexOf('void loop()'));
    assert.match(loopBody, /moveServo\(3, 10\);/);
    assert.match(loopBody, /tidak dijalankan/);
    assert.equal((code.match(/\{/g) || []).length, (code.match(/\}/g) || []).length);   // kurung kurawal seimbang
});

test('run: urutan eksekusi, repeat, dan if', async () => {
    const io = fakeIo();
    const loop = createBlock('repeat', { times: 2 });
    const cond = createBlock('if', { servo: 0, op: '>', value: 100 });     // base = 90 -> salah
    const cond2 = createBlock('if', { servo: 0, op: '<', value: 100 });    // benar
    const p = [createBlock('move', { servo: 0, angle: 45 }), loop, cond, cond2];
    insertBlock(p, createBlock('wait', { seconds: 0.2 }), loop.id);
    insertBlock(p, createBlock('move', { servo: 1, angle: 10 }), cond.id);
    insertBlock(p, createBlock('move', { servo: 2, angle: 20 }), cond2.id);

    assert.equal(await run(p, io, { moveMs: 0 }), 'done');
    assert.deepEqual(io.log, ['move:0=45', 'wait:200', 'wait:200', 'move:2=20']);
});

test('run: preset menggerakkan keempat servo', async () => {
    const io = fakeIo();
    await run([createBlock('preset', { name: 'sleep' })], io, { moveMs: 0 });
    assert.deepEqual(io.state, [90, 30, 30, 10]);
});

test('run: bisa dihentikan di tengah jalan (termasuk forever)', async () => {
    const io = fakeIo();
    const token = makeToken();
    let ticks = 0;
    io.wait = async () => { ticks += 1; if (ticks === 5) { token.cancel(); } };
    const fe = createBlock('forever');
    const p = [createBlock('move', { servo: 0, angle: 10 }), fe];
    insertBlock(p, createBlock('move', { servo: 1, angle: 20 }), fe.id);
    insertBlock(p, createBlock('wait', { seconds: 1 }), fe.id);
    const result = await run(p, io, { token, moveMs: 0 });
    assert.equal(result, 'stopped');
    assert.ok(ticks >= 5 && ticks < 50);
});

test('run: highlight menyala lalu mati untuk tiap blok, juga saat error', async () => {
    const events = [];
    const io = fakeIo();
    io.highlight = (id, on) => events.push(on ? '+' : '-');
    await run([createBlock('wait'), createBlock('wait')], io, { moveMs: 0 });
    assert.deepEqual(events, ['+', '-', '+', '-']);

    const bad = fakeIo(); const ev2 = [];
    bad.highlight = (id, on) => ev2.push(on ? '+' : '-');
    bad.move = async () => { throw new Error('gagal'); };
    await assert.rejects(run([createBlock('move')], bad, { moveMs: 0 }), /gagal/);
    assert.deepEqual(ev2, ['+', '-']);
});

test('kunci prototipe tidak lolos sebagai tipe blok atau nama posisi', () => {
    const clean = sanitizeProgram([
        { type: 'constructor' }, { type: 'toString' }, { type: '__proto__' }, { type: 'hasOwnProperty' },
        { type: 'preset', args: { name: 'constructor' } },
    ]);
    assert.equal(clean.length, 1);
    assert.equal(clean[0].args.name, 'home');                       // dipaksa ke nilai aman
    assert.throws(() => createBlock('constructor'), /tidak dikenal/);
});

test('run: preset memakai io.pose (satu gerakan serempak) bila tersedia', async () => {
    const calls = [];
    const io = fakeIo();
    io.pose = async (angles) => { calls.push(plain(angles)); io.state.splice(0, 4, ...angles); };
    await run([createBlock('preset', { name: 'pick' })], io, { moveMs: 0 });
    assert.deepEqual(calls, [[90, 120, 60, 90]]);
    assert.equal(io.log.filter((x) => x.startsWith('move')).length, 0);       // tidak memecah jadi 4 gerakan
});
