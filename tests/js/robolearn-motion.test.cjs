// Jalankan: npm run test:blocks  (memakai node --test bawaan Node 18+)
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const source = fs.readFileSync(path.join(__dirname, '../../public/js/robolearn-motion.js'), 'utf8');
const sandbox = { module: { exports: {} }, console };
vm.runInNewContext(source, sandbox);
const { Motion, smootherstep, durationFor, follow, PEAK } = sandbox.module.exports;

/** Jam palsu: satu "frame" = 10 ms. */
function rig(initial, opts) {
    let clock = 0, pending = null;
    const frames = [];
    const motion = new Motion(Object.assign({
        angles: initial || [90, 90, 90, 48],
        now: () => clock,
        schedule: (fn) => { pending = fn; },
        onFrame: (a) => frames.push({ t: clock, a }),
    }, opts || {}));
    const run = (ms, step) => {
        const dt = step || 10;
        for (let t = 0; t < ms && pending; t += dt) { clock += dt; const fn = pending; pending = null; fn(); }
    };
    return { motion, frames, run, now: () => clock };
}

test('smootherstep: ujung 0/1, simetris, naik terus, kemiringan nol di ujung', () => {
    assert.equal(smootherstep(0), 0);
    assert.equal(smootherstep(1), 1);
    assert.ok(Math.abs(smootherstep(0.5) - 0.5) < 1e-12);
    assert.equal(smootherstep(-3), 0);
    assert.equal(smootherstep(7), 1);
    let prev = -1;
    for (let i = 0; i <= 100; i += 1) { const v = smootherstep(i / 100); assert.ok(v >= prev); prev = v; }
    assert.ok(smootherstep(0.01) < 1e-4);                 // 1% waktu pertama menempuh < 0,01% jarak (tanpa hentakan)
    assert.ok(1 - smootherstep(0.99) < 1e-4);             // akhir sama landainya
});

test('durationFor menjaga kecepatan puncak di bawah batas dan menjepit rentang', () => {
    assert.equal(durationFor(90, 90), Math.round(1000 * PEAK));      // 90° pada 90°/s
    assert.equal(durationFor(1, 90), 200);                           // minimum
    assert.equal(durationFor(180, 1), 6000);                         // maksimum
    const d = durationFor(120, 60);                                  // 120° @ 60°/s -> puncak harus <= 60°/s
    assert.ok((120 / (d / 1000)) * PEAK <= 60 * 1.001);
});

test('follow: menuju target tanpa melampaui, patuh batas kecepatan', () => {
    let v = 0;
    for (let i = 0; i < 400; i += 1) {
        const next = follow(v, 100, 0.01, 0.08, 240);
        assert.ok(next >= v && next <= 100);
        assert.ok(next - v <= 240 * 0.01 + 1e-9);
        v = next;
    }
    assert.equal(v, 100);
    assert.equal(follow(10, 50, 0.01, 0, 999), 50);                  // tau 0 = langsung
});

test('moveTo: tiba tepat di target, resolve "done", profil pelan-cepat-pelan', async () => {
    const r = rig([0, 0, 0, 0]);
    const p = r.motion.moveTo([90, 0, 0, 0], 1000);
    r.run(1100);
    assert.equal(await p, 'done');
    assert.deepEqual(r.motion.angles, [90, 0, 0, 0]);

    const xs = r.frames.map((f) => f.a[0]);
    for (let i = 1; i < xs.length; i += 1) { assert.ok(xs[i] >= xs[i - 1] - 1e-9, 'tidak boleh mundur'); }
    const at = (ms) => r.frames.filter((f) => f.t <= ms).pop().a[0];
    assert.ok(at(50) < 0.02 * 90, 'awal landai: 5% waktu < 2% jarak');
    assert.ok(at(950) > 0.98 * 90, 'akhir landai');

    let peak = 0;
    for (let i = 1; i < r.frames.length; i += 1) { peak = Math.max(peak, (r.frames[i].a[0] - r.frames[i - 1].a[0]) / ((r.frames[i].t - r.frames[i - 1].t) / 1000)); }
    const avg = 90 / 1.0;
    assert.ok(peak <= avg * PEAK * 1.03, `kecepatan puncak ${peak.toFixed(1)} <= ${(avg * PEAK).toFixed(1)}`);
});

test('moveTo: semua sendi tiba bersamaan walau jaraknya berbeda', async () => {
    const r = rig([0, 0, 0, 0]);
    const p = r.motion.moveTo([180, 30, 0, 90], 800);
    r.run(500);
    const mid = r.motion.angles;
    // pada titik tengah waktu, setiap sendi sudah menempuh fraksi yang sama dari jaraknya
    assert.ok(Math.abs(mid[0] / 180 - mid[1] / 30) < 1e-6 && Math.abs(mid[0] / 180 - mid[3] / 90) < 1e-6);
    r.run(500);
    assert.equal(await p, 'done');
    assert.deepEqual(r.motion.angles, [180, 30, 0, 90]);
});

test('moveTo kedua menyela yang pertama tanpa lonjakan posisi', async () => {
    const r = rig([0, 0, 0, 0]);
    const first = r.motion.moveTo([100, 0, 0, 0], 1000);
    r.run(400);
    const before = r.motion.angles[0];
    const second = r.motion.moveTo([0, 0, 0, 0], 1000);
    assert.equal(await first, 'interrupted');
    r.run(20);
    assert.ok(Math.abs(r.motion.angles[0] - before) < 1, 'lanjut dari posisi saat ini');
    r.run(1200);
    assert.equal(await second, 'done');
    assert.equal(r.motion.angles[0], 0);
});

test('stop: berhenti di tempat, resolve "stopped", dan siap dipakai lagi', async () => {
    const r = rig([0, 0, 0, 0]);
    const p = r.motion.moveTo([100, 0, 0, 0], 1000);
    r.run(300);
    r.motion.stop();
    assert.equal(await p, 'stopped');
    const frozen = r.motion.angles[0];
    r.run(500);
    assert.equal(r.motion.angles[0], frozen);
    const p2 = r.motion.moveTo([0, 0, 0, 0], 400);
    r.run(500);
    assert.equal(await p2, 'done');
});

test('setTarget: mode ikut-target halus, tanpa overshoot, batas kecepatan', () => {
    const r = rig([0, 0, 0, 0]);
    r.motion.setTarget(0, 180);
    r.run(3000);
    assert.equal(r.motion.angles[0], 180);
    let prev = 0;
    r.frames.forEach((f) => { assert.ok(f.a[0] <= 180 && f.a[0] >= prev - 1e-9); prev = f.a[0]; });
    for (let i = 1; i < r.frames.length; i += 1) { assert.ok(r.frames[i].a[0] - r.frames[i - 1].a[0] <= 240 * 0.011 + 1e-6); }
});

test('gerak halus dimatikan: linear pada kecepatan servo mentah (tanpa easing)', async () => {
    const r = rig([0, 0, 0, 0], { smooth: false });
    const p = r.motion.moveTo([100, 0, 0, 0], 5000);                 // ms diabaikan: 100° / 400°/s = 250 ms
    r.run(400);
    assert.equal(await p, 'done');
    const t = r.frames.find((f) => f.a[0] >= 100).t;
    assert.ok(t >= 240 && t <= 270, `tiba di ${t} ms`);
    const first = r.frames[0].a[0];
    assert.ok(first > 0.03 * 100, 'langsung ngebut tanpa fase percepatan');   // inilah gerakan "kaku"
});

test('jarak nol selesai seketika; nilai di luar 0..180 dijepit', async () => {
    const r = rig([10, 10, 10, 10]);
    assert.equal(await r.motion.moveTo([10, 10, 10, 10], 500), 'done');
    const p = r.motion.moveTo([500, -40, 10, 10], 300);
    r.run(400);
    await p;
    assert.deepEqual(r.motion.angles, [180, 0, 10, 10]);
});

test('reset memindahkan tanpa animasi dan membatalkan gerakan berjalan', async () => {
    const r = rig([0, 0, 0, 0]);
    const p = r.motion.moveTo([100, 0, 0, 0], 1000);
    r.run(100);
    r.motion.reset([42, 42, 42, 42]);
    assert.equal(await p, 'interrupted');
    assert.deepEqual(r.motion.angles, [42, 42, 42, 42]);
});
