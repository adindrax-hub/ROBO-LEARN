/*! ROBO-LEARN: mesin gerak servo (halus & aman). Dipakai simulator; model yang sama ada di firmware (motion.h).
 *
 *  Servo hobi yang diperintah langsung ke sudut tujuan akan bergerak secepat motornya mau (± 300-600 derajat/detik),
 *  mulai dan berhenti mendadak. Mesin ini mengubah perintah "pergi ke X" menjadi lintasan:
 *   - moveTo : lintasan berwaktu dengan kurva smootherstep (pelan-cepat-pelan), kecepatan puncak dibatasi.
 *   - setTarget : mengikuti target dengan penghalusan eksponensial + batas kecepatan (untuk slider).
 */
(function (root, factory) {
    if (typeof module === 'object' && module.exports) { module.exports = factory(); }
    else { root.RoboMotion = factory(); }
})(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    const PEAK = 1.875;   // turunan maksimum smootherstep: kecepatan puncak = 1,875 x kecepatan rata-rata
    const DEFAULTS = {
        tau: 0.08,             // konstanta waktu penghalusan mode ikut-target (detik)
        followMaxSpeed: 240,   // batas kecepatan mode ikut-target (derajat/detik)
        rawSpeed: 400,         // kecepatan "servo mentah" bila gerak halus dimatikan (derajat/detik)
        minMs: 200,
        maxMs: 6000,
    };

    function clamp(v, lo, hi) { return Math.min(hi, Math.max(lo, v)); }

    /** 0..1 -> 0..1, kemiringan nol di kedua ujung (mulai dan berhenti tanpa hentakan). */
    function smootherstep(t) {
        const x = clamp(t, 0, 1);
        return x * x * x * (x * (x * 6 - 15) + 10);
    }

    /** Durasi (ms) agar kecepatan PUNCAK tidak melebihi speedDps untuk gerakan sejauh distance derajat. */
    function durationFor(distance, speedDps, options) {
        const o = Object.assign({}, DEFAULTS, options || {});
        const ms = (Math.abs(distance) / Math.max(1, speedDps)) * 1000 * PEAK;
        return Math.round(clamp(ms, o.minMs, o.maxMs));
    }

    /** Satu langkah mode ikut-target: eksponensial dengan batas kecepatan; tidak pernah melampaui target. */
    function follow(current, target, dt, tau, maxSpeed) {
        const diff = target - current;
        if (Math.abs(diff) < 0.02) { return target; }
        if (tau <= 0) { return target; }
        let step = diff * (1 - Math.exp(-dt / tau));
        const limit = maxSpeed * dt;
        if (Math.abs(step) > limit) { step = Math.sign(step) * limit; }
        return current + step;
    }

    class Motion {
        /**
         * opts: angles[] awal, onFrame(angles), now(), schedule(fn), smooth (bawaan true).
         * now/schedule bisa diganti jam palsu untuk pengujian.
         */
        constructor(opts) {
            this.cur = opts.angles.slice();
            this.tgt = opts.angles.slice();
            this.now = opts.now || function () { return Date.now(); };
            this.schedule = opts.schedule || function (fn) { return setTimeout(fn, 16); };
            this.onFrame = opts.onFrame || function () {};
            this.smooth = opts.smooth !== false;
            this.cfg = Object.assign({}, DEFAULTS, opts.config || {});
            this._timed = null;
            this._last = 0;
            this._running = false;
        }

        get angles() { return this.cur.slice(); }
        get moving() { return this._running; }

        setSmooth(on) { this.smooth = !!on; }

        /** Mode ikut-target untuk satu sendi (slider, tombol +/-). Membatalkan gerakan berwaktu. */
        setTarget(index, degrees) {
            this._interrupt('interrupted');
            this.tgt[index] = clamp(degrees, 0, 180);
            this._start();
        }

        /** Gerakan berwaktu semua sendi. Mengembalikan Promise: 'done' | 'stopped' | 'interrupted'. */
        moveTo(targets, ms) {
            this._interrupt('interrupted');
            const end = targets.map(function (v) { return clamp(v, 0, 180); });
            const maxDelta = Math.max.apply(null, end.map(function (v, i) { return Math.abs(v - this.cur[i]); }, this));
            this.tgt = end.slice();
            if (maxDelta < 0.01) { this.cur = end.slice(); this.onFrame(this.cur.slice()); return Promise.resolve('done'); }

            let duration;
            if (this.smooth) { duration = ms === undefined ? durationFor(maxDelta, 90, this.cfg) : ms; }
            else { duration = (maxDelta / this.cfg.rawSpeed) * 1000; }   // linear, secepat servo mentah
            duration = Math.max(20, duration);

            const self = this;
            return new Promise(function (resolve) {
                self._timed = { start: self.cur.slice(), end: end, t0: self.now(), ms: duration, resolve: resolve, ease: self.smooth };
                self._start();
            });
        }

        /** Berhenti di posisi saat ini (tanpa lonjakan). */
        stop() {
            this._interrupt('stopped');
            this.tgt = this.cur.slice();
        }

        /** Pindah tanpa animasi (mis. menyamakan dengan posisi robot saat tersambung). */
        reset(angles) {
            this._interrupt('interrupted');
            this.cur = angles.slice();
            this.tgt = angles.slice();
            this.onFrame(this.cur.slice());
        }

        _interrupt(reason) {
            if (this._timed) { const resolve = this._timed.resolve; this._timed = null; resolve(reason); }
        }

        _start() {
            if (this._running) { return; }
            this._running = true;
            this._last = this.now();
            const self = this;
            this.schedule(function () { self._tick(); });
        }

        _tick() {
            const t = this.now();
            const dt = Math.max(0, (t - this._last) / 1000);
            this._last = t;
            let active = false;

            if (this._timed) {
                const m = this._timed;
                const k = (t - m.t0) / m.ms;
                const done = k >= 1;
                const s = done ? 1 : (m.ease ? smootherstep(k) : k);
                for (let i = 0; i < this.cur.length; i += 1) { this.cur[i] = m.start[i] + (m.end[i] - m.start[i]) * s; }
                if (done) { this._timed = null; m.resolve('done'); } else { active = true; }
            } else {
                for (let i = 0; i < this.cur.length; i += 1) {
                    if (this.smooth) {
                        this.cur[i] = follow(this.cur[i], this.tgt[i], dt, this.cfg.tau, this.cfg.followMaxSpeed);
                    } else {
                        const diff = this.tgt[i] - this.cur[i];
                        const lim = this.cfg.rawSpeed * dt;
                        this.cur[i] = Math.abs(diff) <= lim ? this.tgt[i] : this.cur[i] + Math.sign(diff) * lim;
                    }
                    if (this.cur[i] !== this.tgt[i]) { active = true; }
                }
            }

            this.onFrame(this.cur.slice());
            const self = this;
            if (active) { this.schedule(function () { self._tick(); }); } else { this._running = false; }
        }
    }

    return { Motion: Motion, smootherstep: smootherstep, durationFor: durationFor, follow: follow, PEAK: PEAK, DEFAULTS: DEFAULTS };
});
