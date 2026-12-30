/*! ROBO-LEARN: editor blok "Belajar Coding" (ringan, tanpa dependensi).
 *  - core  : model blok, interpreter, generator kode Arduino (bisa diuji di Node)
 *  - init  : antarmuka (klik/seret blok, jalankan di simulator, kode Arduino)
 */
(function (root, factory) {
    if (typeof module === 'object' && module.exports) { module.exports = factory(); }
    else { root.RoboBlocks = factory(); }
})(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    /* ===================== DATA & BATAS ===================== */
    const SERVOS = [
        { id: 0, name: 'base',     label: 'Base',     pin: 13 },
        { id: 1, name: 'shoulder', label: 'Shoulder', pin: 14 },
        { id: 2, name: 'elbow',    label: 'Elbow',    pin: 26 },
        { id: 3, name: 'gripper',  label: 'Gripper',  pin: 27 },
    ];
    const PRESETS = {
        home:  { label: 'Posisi awal (Home)', angles: [90, 90, 90, 48] },
        sleep: { label: 'Istirahat (Sleep)',  angles: [90, 30, 30, 10] },
        pick:  { label: 'Siap ambil (Pick)',  angles: [90, 120, 60, 90] },
        place: { label: 'Siap taruh (Place)', angles: [180, 80, 100, 20] },
    };
    const LIMITS = { maxBlocks: 120, maxDepth: 4, maxRepeat: 50, maxWait: 10 };
    const OPS = ['>', '<', '='];
    const OP_TEXT = { '>': 'lebih dari', '<': 'kurang dari', '=': 'sama dengan' };

    const CATEGORIES = [
        { id: 'gerakan',     label: 'Gerakan',     hint: 'Gerakkan servo robot ke sudut tertentu.' },
        { id: 'waktu',       label: 'Waktu',       hint: 'Beri jeda di antara gerakan.' },
        { id: 'logika',      label: 'Logika',      hint: 'Jalankan blok hanya jika syarat terpenuhi.' },
        { id: 'pengulangan', label: 'Pengulangan', hint: 'Ulangi sekumpulan blok.' },
    ];

    const TYPES = {
        move:    { cat: 'gerakan',     container: false, defaults: { servo: 0, angle: 90 } },
        preset:  { cat: 'gerakan',     container: false, defaults: { name: 'home' } },
        wait:    { cat: 'waktu',       container: false, defaults: { seconds: 1 } },
        if:      { cat: 'logika',      container: true,  defaults: { servo: 0, op: '>', value: 90 } },
        repeat:  { cat: 'pengulangan', container: true,  defaults: { times: 3 } },
        forever: { cat: 'pengulangan', container: true,  defaults: {} },
    };

    /* ===================== MODEL ===================== */
    // hasOwnProperty: mencegah kunci seperti "__proto__" atau "constructor" lolos dari data tak tepercaya
    function has(obj, key) { return Object.prototype.hasOwnProperty.call(obj, key); }

    let seq = 0;
    function uid() { seq += 1; return 'b' + seq + Math.random().toString(36).slice(2, 6); }

    function clampInt(v, min, max, fallback) {
        const n = parseInt(v, 10);
        if (Number.isNaN(n)) return fallback;
        return Math.min(max, Math.max(min, n));
    }
    function clampNum(v, min, max, fallback) {
        const n = parseFloat(v);
        if (Number.isNaN(n)) return fallback;
        return Math.round(Math.min(max, Math.max(min, n)) * 10) / 10;
    }

    function normalizeArgs(type, a) {
        switch (type) {
            case 'move':    return { servo: clampInt(a.servo, 0, 3, 0), angle: clampInt(a.angle, 0, 180, 90) };
            case 'preset':  return { name: has(PRESETS, a.name) ? a.name : 'home' };
            case 'wait':    return { seconds: clampNum(a.seconds, 0.1, LIMITS.maxWait, 1) };
            case 'repeat':  return { times: clampInt(a.times, 1, LIMITS.maxRepeat, 3) };
            case 'forever': return {};
            case 'if':      return { servo: clampInt(a.servo, 0, 3, 0), op: OPS.indexOf(a.op) >= 0 ? a.op : '>', value: clampInt(a.value, 0, 180, 90) };
            default:        return {};
        }
    }

    function createBlock(type, args) {
        if (!has(TYPES, type)) { throw new Error('Tipe blok tidak dikenal: ' + type); }
        const def = TYPES[type];
        const block = { id: uid(), type: type, args: normalizeArgs(type, Object.assign({}, def.defaults, args || {})) };
        if (def.container) { block.children = []; }
        return block;
    }

    /** Membersihkan data tak tepercaya (mis. dari localStorage): tipe tak dikenal dibuang, nilai dibatasi. */
    function sanitizeProgram(data) {
        const list = Array.isArray(data) ? data : (data && Array.isArray(data.blocks) ? data.blocks : []);
        const counter = { n: 0 };
        function walk(items, depth) {
            const out = [];
            (items || []).forEach(function (item) {
                if (!item || typeof item !== 'object' || !has(TYPES, item.type)) { return; }
                if (counter.n >= LIMITS.maxBlocks) { return; }
                // wadah di tingkat terdalam akan menambah satu tingkat lagi (walau kosong): sama dengan aturan insertBlock
                if (TYPES[item.type].container && depth >= LIMITS.maxDepth) { return; }
                counter.n += 1;
                const block = createBlock(item.type, item.args || {});
                if (TYPES[item.type].container) { block.children = walk(item.children, depth + 1); }
                out.push(block);
            });
            return out;
        }
        return walk(list, 1);
    }

    function exampleProgram() {
        return [
            createBlock('move', { servo: 0, angle: 90 }),
            createBlock('move', { servo: 1, angle: 45 }),
            createBlock('wait', { seconds: 1 }),
            createBlock('move', { servo: 0, angle: 0 }),
        ];
    }

    function findBlock(list, id, parent) {
        for (let i = 0; i < list.length; i += 1) {
            const b = list[i];
            if (b.id === id) { return { block: b, list: list, index: i, parent: parent || null }; }
            if (b.children) {
                const r = findBlock(b.children, id, b);
                if (r) { return r; }
            }
        }
        return null;
    }
    function countBlocks(list) {
        return list.reduce(function (n, b) { return n + 1 + (b.children ? countBlocks(b.children) : 0); }, 0);
    }
    function listDepth(list) {
        let d = 1;
        list.forEach(function (b) { if (b.children) { d = Math.max(d, 1 + listDepth(b.children)); } });
        return d;
    }
    function isDescendant(block, id) { return !!(block.children && findBlock(block.children, id)); }

    function withinLimits(program) { return countBlocks(program) <= LIMITS.maxBlocks && listDepth(program) <= LIMITS.maxDepth; }

    /** Menyisipkan blok ke daftar utama (containerId = null) atau ke dalam blok wadah. */
    function insertBlock(program, block, containerId, index) {
        let list = program;
        if (containerId) {
            const target = findBlock(program, containerId);
            if (!target || !target.block.children) { return false; }
            list = target.block.children;
        }
        const at = Math.min(Math.max(index === undefined ? list.length : index, 0), list.length);
        list.splice(at, 0, block);
        if (!withinLimits(program)) { list.splice(at, 1); return false; }
        return true;
    }

    function removeBlock(program, id) {
        const f = findBlock(program, id);
        if (!f) { return false; }
        f.list.splice(f.index, 1);
        return true;
    }

    /** Memindahkan blok. Gagal jika memindahkan ke dalam dirinya sendiri atau melewati batas. */
    function moveBlock(program, id, containerId, index) {
        const f = findBlock(program, id);
        if (!f) { return false; }
        if (containerId && (containerId === id || isDescendant(f.block, containerId))) { return false; }
        const sameList = (containerId || null) === (f.parent ? f.parent.id : null);
        f.list.splice(f.index, 1);
        let at = index === undefined ? Number.MAX_SAFE_INTEGER : index;
        if (sameList && at > f.index) { at -= 1; }
        if (!insertBlock(program, f.block, containerId || null, at)) {
            f.list.splice(f.index, 0, f.block);
            return false;
        }
        return true;
    }

    function moveBy(program, id, delta) {
        const f = findBlock(program, id);
        if (!f) { return false; }
        const to = f.index + delta;
        if (to < 0 || to >= f.list.length) { return false; }
        const tmp = f.list[to]; f.list[to] = f.list[f.index]; f.list[f.index] = tmp;
        return true;
    }

    /* ===================== PENJELASAN ===================== */
    function explain(list) {
        const rows = [];
        function walk(items, depth) {
            items.forEach(function (b) {
                const a = b.args;
                let text = '';
                switch (b.type) {
                    case 'move':    text = 'Servo ' + SERVOS[a.servo].name + ' bergerak ke ' + a.angle + '°.'; break;
                    case 'preset':  text = 'Robot menuju posisi ' + PRESETS[a.name].label + '.'; break;
                    case 'wait':    text = 'Tunggu ' + a.seconds + ' detik sebelum blok berikutnya.'; break;
                    case 'repeat':  text = 'Ulangi blok di dalamnya sebanyak ' + a.times + ' kali.'; break;
                    case 'forever': text = 'Ulangi blok di dalamnya terus-menerus sampai ditekan Hentikan.'; break;
                    case 'if':      text = 'Jika sudut servo ' + SERVOS[a.servo].name + ' ' + OP_TEXT[a.op] + ' ' + a.value + '°, jalankan blok di dalamnya.'; break;
                    default:        text = '';
                }
                rows.push({ id: b.id, depth: depth, text: text });
                if (b.children) { walk(b.children, depth + 1); }
            });
        }
        walk(list, 0);
        return rows;
    }

    /* ===================== GENERATOR KODE ARDUINO ===================== */
    function toArduino(program) {
        const pad = function (n) { return '  '.repeat(n); };
        function gen(items, indent, level) {
            const out = [];
            items.forEach(function (b) {
                const a = b.args;
                switch (b.type) {
                    case 'move':
                        out.push(pad(indent) + 'moveServo(' + a.servo + ', ' + a.angle + ');   // ' + SERVOS[a.servo].name);
                        break;
                    case 'preset':
                        out.push(pad(indent) + '// posisi ' + PRESETS[a.name].label);
                        PRESETS[a.name].angles.forEach(function (ang, i) { out.push(pad(indent) + 'moveServo(' + i + ', ' + ang + ');'); });
                        break;
                    case 'wait':
                        out.push(pad(indent) + 'delay(' + Math.round(a.seconds * 1000) + ');');
                        break;
                    case 'repeat':
                        out.push(pad(indent) + 'for (int i' + level + ' = 0; i' + level + ' < ' + a.times + '; i' + level + '++) {');
                        out.push.apply(out, gen(b.children, indent + 1, level + 1));
                        out.push(pad(indent) + '}');
                        break;
                    case 'forever':
                        out.push(pad(indent) + 'while (true) {');
                        out.push.apply(out, gen(b.children, indent + 1, level + 1));
                        out.push(pad(indent + 1) + 'delay(20);');
                        out.push(pad(indent) + '}');
                        break;
                    case 'if':
                        out.push(pad(indent) + 'if (angles[' + a.servo + '] ' + (a.op === '=' ? '==' : a.op) + ' ' + a.value + ') {');
                        out.push.apply(out, gen(b.children, indent + 1, level + 1));
                        out.push(pad(indent) + '}');
                        break;
                    default: break;
                }
            });
            return out;
        }

        const foreverAt = program.findIndex(function (b) { return b.type === 'forever'; });
        const setupBlocks = foreverAt < 0 ? program : program.slice(0, foreverAt);
        const loopBlocks = foreverAt < 0 ? [] : program[foreverAt].children;
        const ignored = foreverAt >= 0 && foreverAt < program.length - 1;

        const lines = [
            '// Dibuat oleh ROBO-LEARN (Belajar Coding)',
            '// Sketch mandiri untuk ESP32 + 4 servo. Library: ESP32Servo',
            '#include <ESP32Servo.h>',
            '',
            'const int SERVO_PINS[4] = {' + SERVOS.map(function (s) { return s.pin; }).join(', ') + '};   // base, shoulder, elbow, gripper',
            'int angles[4] = {90, 90, 90, 48};   // posisi awal',
            'Servo servos[4];',
            '',
            '// Gerakkan servo ke sudut target secara halus (1 derajat tiap 8 ms)',
            'void moveServo(int i, int target) {',
            '  target = constrain(target, 0, 180);',
            '  while (angles[i] != target) {',
            '    angles[i] += (angles[i] < target) ? 1 : -1;',
            '    servos[i].write(angles[i]);',
            '    delay(8);',
            '  }',
            '}',
            '',
            'void setup() {',
            '  for (int t = 0; t < 4; t++) ESP32PWM::allocateTimer(t);',
            '  for (int i = 0; i < 4; i++) {',
            '    servos[i].setPeriodHertz(50);',
            '    servos[i].attach(SERVO_PINS[i], 500, 2400);',
            '    servos[i].write(angles[i]);',
            '  }',
        ];
        if (setupBlocks.length) { lines.push('', '  // --- program (dijalankan sekali) ---'); lines.push.apply(lines, gen(setupBlocks, 1, 1)); }
        lines.push('}', '', 'void loop() {');
        if (loopBlocks.length) { lines.push('  // --- diulang terus-menerus ---'); lines.push.apply(lines, gen(loopBlocks, 1, 1)); }
        if (ignored) { lines.push('  // Catatan: blok setelah "ulangi selamanya" tidak dijalankan.'); }
        lines.push('}', '');
        return lines.join('\n');
    }

    /* ===================== INTERPRETER ===================== */
    function compare(a, op, b) { return op === '>' ? a > b : (op === '<' ? a < b : a === b); }

    function makeToken() {
        const t = { cancelled: false, cbs: [] };
        t.cancel = function () { t.cancelled = true; t.cbs.splice(0).forEach(function (f) { f(); }); };
        t.onCancel = function (f) { t.cbs.push(f); };
        return t;
    }

    /**
     * Menjalankan program. io = { move(servo, angle, ms) → Promise, wait(ms) → Promise,
     * get(servo) → sudut, highlight?(id, on) }. Mengembalikan 'done' atau 'stopped'.
     */
    async function run(program, io, options) {
        const opts = options || {};
        const token = opts.token || makeToken();
        const moveMs = opts.moveMs === undefined ? 0 : opts.moveMs;

        async function exec(list) {
            for (let i = 0; i < list.length; i += 1) {
                if (token.cancelled) { return; }
                const b = list[i];
                const a = b.args;
                if (io.highlight) { io.highlight(b.id, true); }
                try {
                    switch (b.type) {
                        case 'move':
                            await io.move(a.servo, a.angle, moveMs);
                            break;
                        case 'preset':
                            if (io.pose) { await io.pose(PRESETS[a.name].angles, moveMs); }
                            else { await Promise.all(PRESETS[a.name].angles.map(function (ang, s) { return io.move(s, ang, moveMs); })); }
                            break;
                        case 'wait':
                            await io.wait(a.seconds * 1000);
                            break;
                        case 'repeat':
                            for (let n = 0; n < a.times && !token.cancelled; n += 1) { await exec(b.children); }
                            break;
                        case 'forever':
                            while (!token.cancelled) { await exec(b.children); await io.wait(20); }
                            break;
                        case 'if':
                            if (compare(io.get(a.servo), a.op, a.value)) { await exec(b.children); }
                            break;
                        default: break;
                    }
                } finally {
                    if (io.highlight) { io.highlight(b.id, false); }
                }
            }
        }
        await exec(program);
        return token.cancelled ? 'stopped' : 'done';
    }

    const core = {
        SERVOS, PRESETS, LIMITS, CATEGORIES, TYPES, OPS,
        createBlock, sanitizeProgram, exampleProgram, findBlock, countBlocks, listDepth,
        insertBlock, removeBlock, moveBlock, moveBy, explain, toArduino, run, makeToken,
    };

    /* ===================== ANTARMUKA ===================== */
    const COLOR = {
        hat: 'bg-violet-600', gerakan: 'bg-blue-600', waktu: 'bg-amber-700',
        logika: 'bg-pink-600', pengulangan: 'bg-emerald-600',
    };
    const BORDER = {
        gerakan: 'border-blue-300', waktu: 'border-amber-300', logika: 'border-pink-300', pengulangan: 'border-emerald-300',
    };
    const DOT = { gerakan: 'bg-blue-600', waktu: 'bg-amber-700', logika: 'bg-pink-600', pengulangan: 'bg-emerald-600' };
    const PALETTE = {
        gerakan: ['move', 'preset'], waktu: ['wait'], logika: ['if'], pengulangan: ['repeat', 'forever'],
    };

    function h(tag, cls, attrs, children) {
        const el = document.createElement(tag);
        if (cls) { el.className = cls; }
        Object.keys(attrs || {}).forEach(function (k) {
            const v = attrs[k];
            if (v === false || v === null || v === undefined) { return; }
            if (k === 'text') { el.textContent = v; } else { el.setAttribute(k, v === true ? '' : v); }
        });
        (children || []).forEach(function (c) { el.appendChild(typeof c === 'string' ? document.createTextNode(c) : c); });
        return el;
    }

    function init(options) {
        const rootEl = options.root;
        if (!rootEl) { return null; }
        const storageKey = options.storageKey || 'robolearn.blocks.v1';

        const state = {
            program: [], category: 'gerakan', target: null, panel: 'penjelasan',
            running: false, token: null, drag: null, message: '',
        };

        /* ---------- penyimpanan ---------- */
        function load() {
            try {
                const raw = window.localStorage.getItem(storageKey);
                if (raw) { return sanitizeProgram(JSON.parse(raw)); }
            } catch (e) { console.warn('Gagal membaca program tersimpan', e); }
            return null;
        }
        let saveTimer = null;
        function save() {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(function () {
                try { window.localStorage.setItem(storageKey, JSON.stringify({ v: 1, blocks: state.program })); }
                catch (e) { console.warn('Gagal menyimpan program', e); }
            }, 300);
        }

        /* ---------- util tampilan ---------- */
        function setMessage(text) {
            state.message = text;
            const el = rootEl.querySelector('[data-role="status"]');
            if (el) { el.textContent = text; }
        }
        function targetLabel() {
            const f = state.target ? findBlock(state.program, state.target) : null;
            if (!f) { state.target = null; return 'ke program utama'; }
            return 'ke dalam blok ' + (f.block.type === 'repeat' ? 'ulangi' : (f.block.type === 'if' ? 'jika' : 'ulangi selamanya'));
        }
        function changed() { save(); renderWorkspace(); renderSide(); }

        function addBlock(type) {
            if (state.running) { return; }
            const b = createBlock(type);
            if (!insertBlock(state.program, b, state.target, undefined)) {
                setMessage('Batas blok atau kedalaman tercapai (maks ' + LIMITS.maxBlocks + ' blok, ' + LIMITS.maxDepth + ' tingkat).');
                return;
            }
            setMessage('Blok ditambahkan ' + targetLabel() + '.');
            changed();
        }

        /* ---------- kolom kiri: palet ---------- */
        function renderPalette() {
            const wrap = rootEl.querySelector('[data-role="palette"]');
            wrap.textContent = '';
            wrap.appendChild(h('p', 'px-1 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 font-mono', { text: 'Kategori blok' }));

            const tabs = h('div', 'flex flex-row gap-2 overflow-x-auto pb-2 lg:flex-col lg:overflow-visible', { role: 'tablist', 'aria-label': 'Kategori blok' });
            CATEGORIES.forEach(function (c) {
                const active = state.category === c.id;
                const btn = h('button',
                    'flex shrink-0 items-center gap-2 rounded-xl px-3 py-2.5 text-left text-xs font-bold transition ' +
                    (active ? 'bg-blue-100 text-blue-700' : 'text-slate-600 hover:bg-slate-200/60'),
                    { type: 'button', role: 'tab', 'aria-selected': active ? 'true' : 'false' },
                    [h('span', 'h-2.5 w-2.5 rounded-full ' + DOT[c.id], { 'aria-hidden': 'true' }), c.label]);
                btn.addEventListener('click', function () { state.category = c.id; renderPalette(); });
                tabs.appendChild(btn);
            });
            wrap.appendChild(tabs);

            const cat = CATEGORIES.filter(function (c) { return c.id === state.category; })[0];
            wrap.appendChild(h('p', 'px-1 pt-2 text-[11px] leading-relaxed text-slate-500', { text: cat.hint }));

            const list = h('div', 'mt-3 flex flex-col gap-2');
            PALETTE[state.category].forEach(function (type) {
                const def = TYPES[type];
                const label = paletteLabel(type);
                const item = h('div',
                    'flex cursor-grab items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-mono text-xs font-semibold text-white shadow-sm ' + COLOR[def.cat],
                    { role: 'button', tabindex: '0', draggable: 'true', 'aria-label': 'Tambah blok ' + label },
                    [h('span', '', { text: label }), h('span', 'rounded-md bg-white/25 px-1.5 text-sm leading-5', { 'aria-hidden': 'true', text: '+' })]);
                item.addEventListener('click', function () { addBlock(type); });
                item.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); addBlock(type); } });
                item.addEventListener('dragstart', function (e) {
                    state.drag = { kind: 'new', type: type };
                    e.dataTransfer.effectAllowed = 'copy';
                    e.dataTransfer.setData('text/plain', 'robolearn');
                });
                item.addEventListener('dragend', function () { state.drag = null; clearIndicator(); });
                list.appendChild(item);
            });
            wrap.appendChild(list);
            wrap.appendChild(h('p', 'mt-4 flex items-start gap-1.5 px-1 text-[11px] leading-relaxed text-slate-500', { text: 'Klik blok untuk menambahkan, atau seret ke area kerja.' }));
        }
        function paletteLabel(type) {
            return { move: 'gerakkan [servo] ke [sudut]°', preset: 'posisi [nama]', wait: 'tunggu [n] detik',
                     if: 'jika [servo] [syarat] [nilai]°', repeat: 'ulangi [n] kali', forever: 'ulangi selamanya' }[type];
        }

        /* ---------- kolom tengah: area kerja ---------- */
        function selectField(opts, value, onChange, label) {
            const sel = h('select', 'rounded-md bg-white px-1.5 py-1 text-xs font-semibold text-slate-800', { 'aria-label': label });
            opts.forEach(function (o) {
                const opt = h('option', '', { value: String(o[0]), text: o[1] });
                if (String(o[0]) === String(value)) { opt.selected = true; }
                sel.appendChild(opt);
            });
            sel.addEventListener('change', function () { onChange(sel.value); });
            return sel;
        }
        function numberField(value, min, max, step, onChange, label) {
            const input = h('input', 'w-16 rounded-md bg-white px-1.5 py-1 text-xs font-semibold text-slate-800',
                { type: 'number', min: String(min), max: String(max), step: String(step), value: String(value), inputmode: 'decimal', 'aria-label': label });
            input.addEventListener('change', function () {
                onChange(input.value);
                const f = input.closest('[data-id]') ? findBlock(state.program, input.closest('[data-id]').getAttribute('data-id')) : null;
                if (f) { input.value = String(firstNumber(f.block.args, label)); }
            });
            return input;
        }
        function firstNumber(args, label) {
            if (label === 'Sudut') { return args.angle; }
            if (label === 'Detik') { return args.seconds; }
            if (label === 'Jumlah ulangan') { return args.times; }
            return args.value;
        }
        function setArgs(id, patch) {
            const f = findBlock(state.program, id);
            if (!f) { return; }
            f.block.args = normalizeArgs(f.block.type, Object.assign({}, f.block.args, patch));
            save(); renderSide();
        }

        // angka dan satuannya (°, detik, kali) dibungkus agar tidak terpisah ke baris baru
        function withUnit(input, unit) {
            return h('span', 'inline-flex items-center gap-1 whitespace-nowrap', {}, [input, unit]);
        }

        const SERVO_OPTS = SERVOS.map(function (s) { return [s.id, s.label]; });

        function blockFields(b) {
            const a = b.args;
            const label = function (t) { return h('span', '', { text: t }); };
            switch (b.type) {
                case 'move': return [label('gerakkan'),
                    selectField(SERVO_OPTS, a.servo, function (v) { setArgs(b.id, { servo: v }); }, 'Servo'),
                    label('ke'), withUnit(numberField(a.angle, 0, 180, 1, function (v) { setArgs(b.id, { angle: v }); }, 'Sudut'), '°')];
                case 'preset': return [label('posisi'),
                    selectField(Object.keys(PRESETS).map(function (k) { return [k, PRESETS[k].label]; }), a.name, function (v) { setArgs(b.id, { name: v }); }, 'Posisi')];
                case 'wait': return [label('tunggu'),
                    withUnit(numberField(a.seconds, 0.1, LIMITS.maxWait, 0.1, function (v) { setArgs(b.id, { seconds: v }); }, 'Detik'), 'detik')];
                case 'repeat': return [label('ulangi'),
                    withUnit(numberField(a.times, 1, LIMITS.maxRepeat, 1, function (v) { setArgs(b.id, { times: v }); }, 'Jumlah ulangan'), 'kali')];
                case 'forever': return [label('ulangi selamanya')];
                case 'if': return [label('jika sudut'),
                    selectField(SERVO_OPTS, a.servo, function (v) { setArgs(b.id, { servo: v }); }, 'Servo'),
                    selectField(OPS.map(function (o) { return [o, o]; }), a.op, function (v) { setArgs(b.id, { op: v }); }, 'Syarat'),
                    withUnit(numberField(a.value, 0, 180, 1, function (v) { setArgs(b.id, { value: v }); }, 'Nilai'), '°')];
                default: return [];
            }
        }

        function iconButton(text, aria, onClick) {
            const btn = h('button', 'rounded-md bg-white/20 px-1.5 py-0.5 text-xs font-bold hover:bg-white/35', { type: 'button', 'aria-label': aria, title: aria, text: text });
            btn.addEventListener('click', function (e) { e.stopPropagation(); onClick(); });
            return btn;
        }

        function renderBlock(b) {
            const def = TYPES[b.type];
            const selected = state.target === b.id;
            const wrap = h('div', 'rounded-2xl text-white shadow-sm ' + COLOR[def.cat] + (selected ? ' ring-2 ring-offset-2 ring-slate-800' : ''), { 'data-id': b.id });
            const head = h('div', 'flex flex-wrap items-center gap-2 px-3 py-2 font-mono text-xs font-semibold');

            const grip = h('span', 'cursor-grab select-none px-0.5 text-base leading-none opacity-80', { draggable: 'true', title: 'Seret untuk memindahkan', text: '⠿' });
            grip.addEventListener('dragstart', function (e) {
                state.drag = { kind: 'move', id: b.id };
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', 'robolearn');
                try { e.dataTransfer.setDragImage(wrap, 16, 16); } catch (err) { /* abaikan */ }
            });
            grip.addEventListener('dragend', function () { state.drag = null; clearIndicator(); });
            head.appendChild(grip);
            blockFields(b).forEach(function (el) { head.appendChild(el); });
            head.appendChild(h('span', 'ml-auto flex gap-1', {}, [
                iconButton('▲', 'Naikkan blok', function () { if (moveBy(state.program, b.id, -1)) { changed(); } }),
                iconButton('▼', 'Turunkan blok', function () { if (moveBy(state.program, b.id, 1)) { changed(); } }),
                iconButton('✕', 'Hapus blok', function () { removeBlock(state.program, b.id); if (state.target === b.id) { state.target = null; } changed(); }),
            ]));
            wrap.appendChild(head);

            if (def.container) {
                head.addEventListener('click', function (e) {
                    if (e.target.closest('select,input,button,[draggable="true"]')) { return; }
                    state.target = state.target === b.id ? null : b.id;
                    setMessage('Blok baru akan masuk ' + targetLabel() + '.');
                    renderWorkspace();
                });
                head.classList.add('cursor-pointer');
                const inner = h('div', 'mx-2 mb-2 ml-4 min-h-[2.5rem] space-y-2 rounded-xl border-l-8 bg-white/10 py-2 pl-2 pr-1 ' + BORDER[def.cat], { 'data-container': b.id });
                b.children.forEach(function (c) { inner.appendChild(renderBlock(c)); });
                if (!b.children.length) {
                    inner.appendChild(h('p', 'px-1 text-[11px] italic opacity-80', { 'data-empty': '', text: 'Kosong. Klik judul blok ini, lalu tambahkan blok.' }));
                }
                attachDrop(inner, b.id);
                wrap.appendChild(inner);
            }
            return wrap;
        }

        /* ---------- seret & lepas ---------- */
        function blockChildren(listEl) {
            return Array.prototype.filter.call(listEl.children, function (c) { return c.hasAttribute('data-id'); });
        }
        function indexFromPoint(listEl, y) {
            const kids = blockChildren(listEl);
            for (let i = 0; i < kids.length; i += 1) {
                const r = kids[i].getBoundingClientRect();
                if (y < r.top + r.height / 2) { return i; }
            }
            return kids.length;
        }
        let indicator = null;
        function clearIndicator() { if (indicator && indicator.parentNode) { indicator.parentNode.removeChild(indicator); } indicator = null; }
        function showIndicator(listEl, index) {
            if (!indicator) { indicator = h('div', 'h-1.5 rounded-full bg-slate-900/70', { 'data-indicator': '' }); }
            const kids = blockChildren(listEl);
            if (kids[index]) { listEl.insertBefore(indicator, kids[index]); } else { listEl.appendChild(indicator); }
        }
        function attachDrop(listEl, containerId) {
            listEl.addEventListener('dragover', function (e) {
                if (!state.drag) { return; }
                e.preventDefault(); e.stopPropagation();
                showIndicator(listEl, indexFromPoint(listEl, e.clientY));
            });
            listEl.addEventListener('drop', function (e) {
                if (!state.drag) { return; }
                e.preventDefault(); e.stopPropagation();
                const index = indexFromPoint(listEl, e.clientY);
                const drag = state.drag;
                state.drag = null; clearIndicator();
                let ok;
                if (drag.kind === 'new') { ok = insertBlock(state.program, createBlock(drag.type), containerId, index); }
                else { ok = moveBlock(state.program, drag.id, containerId, index); }
                if (!ok) { setMessage('Blok tidak bisa diletakkan di sini (batas atau memindahkan ke dalam dirinya sendiri).'); }
                changed();
            });
        }

        function renderWorkspace() {
            const wrap = rootEl.querySelector('[data-role="workspace"]');
            wrap.textContent = '';
            const hat = h('div', 'rounded-2xl bg-violet-600 px-4 py-2.5 font-mono text-xs font-semibold text-white shadow-sm', { text: 'ketika program dimulai' });
            wrap.appendChild(hat);

            const rootSelected = state.target === null;
            const list = h('div', 'min-h-[6rem] space-y-2 rounded-2xl border-2 border-dashed p-2 ' + (rootSelected ? 'border-slate-300' : 'border-transparent'), { 'data-container': '' });
            state.program.forEach(function (b) { list.appendChild(renderBlock(b)); });
            if (!state.program.length) {
                list.appendChild(h('p', 'px-2 py-6 text-center text-xs text-slate-400', { text: 'Belum ada blok. Pilih blok di sebelah kiri untuk memulai.' }));
            }
            attachDrop(list, null);
            list.addEventListener('click', function (e) {
                if (e.target === list) { state.target = null; setMessage('Blok baru akan masuk ke program utama.'); renderWorkspace(); }
            });
            wrap.appendChild(list);
            wrap.classList.toggle('pointer-events-none', state.running);
            wrap.classList.toggle('opacity-70', state.running);
        }

        /* ---------- kolom kanan: penjelasan & kode ---------- */
        function copyText(text, done) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done).catch(function () { fallbackCopy(text, done); });
            } else { fallbackCopy(text, done); }
        }
        function fallbackCopy(text, done) {
            const area = h('textarea', '', { 'aria-hidden': 'true' });
            area.value = text; document.body.appendChild(area); area.select();
            try { document.execCommand('copy'); done(); } catch (e) { console.error('Gagal menyalin', e); }
            area.remove();
        }

        function renderSide() {
            const wrap = rootEl.querySelector('[data-role="side"]');
            wrap.textContent = '';
            const tabs = h('div', 'mb-4 flex gap-2', { role: 'tablist' });
            [['penjelasan', 'Penjelasan'], ['kode', 'Kode Arduino']].forEach(function (t) {
                const active = state.panel === t[0];
                const btn = h('button', 'rounded-lg px-3 py-1.5 text-xs font-bold transition ' + (active ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'),
                    { type: 'button', role: 'tab', 'aria-selected': active ? 'true' : 'false', text: t[1] });
                btn.addEventListener('click', function () { state.panel = t[0]; renderSide(); });
                tabs.appendChild(btn);
            });
            wrap.appendChild(tabs);

            if (state.panel === 'penjelasan') {
                wrap.appendChild(h('h3', 'mb-3 text-base font-bold text-slate-900', { text: 'Apa arti blok ini?' }));
                const rows = explain(state.program);
                if (!rows.length) { wrap.appendChild(h('p', 'text-sm text-slate-500', { text: 'Tambahkan blok untuk melihat penjelasannya di sini.' })); return; }
                const ol = h('ol', 'space-y-3');
                rows.forEach(function (r, i) {
                    const li = h('li', 'text-sm text-slate-600', { 'data-explain': r.id, style: 'padding-left:' + (r.depth * 14) + 'px' }, [
                        h('span', 'block font-mono text-[11px] font-bold text-blue-600', { text: String(i + 1).padStart(2, '0') }), r.text]);
                    ol.appendChild(li);
                });
                wrap.appendChild(ol);
            } else {
                const code = toArduino(state.program);
                const actions = h('div', 'mb-3 flex flex-wrap gap-2');
                const copyBtn = h('button', 'rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-700', { type: 'button', text: 'Salin kode' });
                copyBtn.addEventListener('click', function () { copyText(code, function () { copyBtn.textContent = 'Tersalin'; setTimeout(function () { copyBtn.textContent = 'Salin kode'; }, 1500); }); });
                const dlBtn = h('button', 'rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200', { type: 'button', text: 'Unduh .ino' });
                dlBtn.addEventListener('click', function () {
                    const url = URL.createObjectURL(new Blob([code], { type: 'text/plain' }));
                    const a = h('a', '', { href: url, download: 'robolearn_program.ino' });
                    document.body.appendChild(a); a.click(); a.remove();
                    setTimeout(function () { URL.revokeObjectURL(url); }, 500);
                });
                actions.appendChild(copyBtn); actions.appendChild(dlBtn);
                wrap.appendChild(actions);
                wrap.appendChild(h('pre', 'max-h-[55vh] overflow-auto rounded-xl bg-slate-900 p-3 font-mono text-[11px] leading-relaxed text-slate-100', { 'data-role': 'code', text: code }));
                wrap.appendChild(h('p', 'mt-2 text-[11px] leading-relaxed text-slate-500', { text: 'Sketch mandiri: unggah lewat Arduino IDE. Pin servo: 13, 14, 26, 27.' }));
            }
        }

        /* ---------- toolbar & eksekusi ---------- */
        function makeIo(token) {
            // Gerakan diserahkan ke simulator (options.moveTo): satu gerakan = satu perintah berwaktu yang halus,
            // durasi dihitung dari jarak dan pengaturan "Kecepatan" di simulator. Promise selesai saat gerakan tiba.
            const moveTo = options.moveTo || function (targets) {
                targets.forEach(function (angle, servo) { if (options.onMove) { options.onMove(servo, angle); } });
                return Promise.resolve('done');
            };
            const current = function () { return (options.getAngles ? options.getAngles() : SERVOS.map(function (s) { return options.getAngle(s.id); })).slice(); };
            return {
                move: function (servo, angle) {
                    const targets = current();
                    targets[servo] = Math.min(180, Math.max(0, angle));
                    return moveTo(targets);
                },
                pose: function (angles) { return moveTo(angles.slice()); },
                wait: function (ms) {
                    return new Promise(function (resolve) {
                        const t = setTimeout(resolve, ms);
                        token.onCancel(function () { clearTimeout(t); resolve(); });
                    });
                },
                get: function (servo) { return options.getAngle(servo); },
                highlight: function (id, on) {
                    const el = rootEl.querySelector('[data-id="' + id + '"]');
                    if (!el) { return; }
                    ['ring-4', 'ring-yellow-300'].forEach(function (c) { el.classList.toggle(c, on); });
                },
            };
        }

        function runProgram() {
            if (state.running) { return; }
            if (!state.program.length) { setMessage('Susun blok dulu sebelum menjalankan.'); return; }
            state.token = makeToken();
            state.running = true;
            setMessage('Berjalan…');
            renderToolbar(); renderWorkspace();
            run(state.program, makeIo(state.token), { token: state.token }).then(function (result) {
                state.running = false;
                setMessage(result === 'stopped' ? 'Dihentikan.' : 'Selesai.');
                renderToolbar(); renderWorkspace();
            }).catch(function (err) {
                console.error('Program gagal dijalankan', err);
                state.running = false; setMessage('Terjadi kesalahan saat menjalankan program.');
                renderToolbar(); renderWorkspace();
            });
        }
        function stopProgram() {
            if (state.token) { state.token.cancel(); }
            if (options.onStop) { options.onStop(); }   // hentikan juga gerakan yang sedang berjalan (dan robot)
        }

        function toolBtn(text, cls, onClick, disabled, aria) {
            const b = h('button', 'rounded-xl px-3.5 py-2 text-xs font-bold transition disabled:cursor-not-allowed disabled:opacity-40 ' + cls,
                { type: 'button', disabled: disabled, 'aria-label': aria || text, text: text });
            b.addEventListener('click', onClick);
            return b;
        }
        function renderToolbar() {
            const bar = rootEl.querySelector('[data-role="toolbar"]');
            bar.textContent = '';
            bar.appendChild(toolBtn('▶ Jalankan', 'bg-emerald-600 text-white hover:bg-emerald-700', runProgram, state.running, 'Jalankan program'));
            bar.appendChild(toolBtn('■ Hentikan', 'bg-red-600 text-white hover:bg-red-700', stopProgram, !state.running, 'Hentikan program'));
            bar.appendChild(toolBtn('Contoh', 'bg-slate-100 text-slate-700 hover:bg-slate-200', function () { state.program = exampleProgram(); state.target = null; setMessage('Contoh dimuat.'); changed(); }, state.running, 'Muat contoh program'));
            bar.appendChild(toolBtn('Hapus semua', 'bg-slate-100 text-slate-700 hover:bg-red-50 hover:text-red-600', function () {
                if (state.program.length && !window.confirm('Hapus semua blok?')) { return; }
                state.program = []; state.target = null; setMessage('Semua blok dihapus.'); changed();
            }, state.running, 'Hapus semua blok'));
        }

        /* ---------- kerangka ---------- */
        rootEl.textContent = '';
        rootEl.appendChild(h('div', 'flex flex-col gap-0 lg:flex-row', {}, [
            h('aside', 'border-b border-slate-200 bg-slate-100 p-3 lg:w-64 lg:shrink-0 lg:border-b-0 lg:border-r', { 'data-role': 'palette' }),
            h('section', 'min-w-0 flex-1 p-4', {}, [
                h('div', 'mb-3 flex flex-wrap items-center gap-2', { 'data-role': 'toolbar' }),
                h('p', 'mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 font-mono', { text: 'Area kerja / program Anda' }),
                h('div', 'space-y-2', { 'data-role': 'workspace' }),
                h('p', 'mt-3 text-xs font-semibold text-slate-500', { 'data-role': 'status', 'aria-live': 'polite' }),
            ]),
            h('aside', 'border-t border-slate-200 p-4 lg:w-80 lg:shrink-0 lg:border-l lg:border-t-0', { 'data-role': 'side' }),
        ]));

        state.program = load() || exampleProgram();
        renderPalette(); renderToolbar(); renderWorkspace(); renderSide();
        setMessage('Klik blok di kiri untuk menambah, lalu tekan Jalankan.');

        return {
            getProgram: function () { return state.program; },
            run: runProgram, stop: stopProgram,
            reset: function (list) { state.program = list || []; changed(); },
        };
    }

    return { core: core, init: init, version: 1 };
});
