import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { VRMLoaderPlugin, VRMUtils } from '@pixiv/three-vrm';

const $ = (s) => document.querySelector(s);
const body = document.body;

/* ---------- Avatar ---------- */

// KONSTANTA ARAH. Kalau gerak tangan terlihat terbalik di avatarmu, ubah tandanya (1 <-> -1):
const FWD = 1;    // 1 = lengan terangkat ke DEPAN (kalau malah ke belakang, jadikan -1)
const BEND = 1;   // 1 = siku menekuk ke depan (kalau ke belakang, jadikan -1)
const PALM = 1;   // 1 = telapak menghadap atas pada gestur terbuka (kalau ke bawah, jadikan -1)

// Satuan radian. lz/rz = lengan turun (kiri negatif, kanan positif; 0 = sejajar bahu, kiri positif = terangkat),
// lx/rx = lengan maju ke depan, le/re = tekukan siku, lh/rh = putaran telapak, hX/hY/hZ = gerak kepala.
// Kiri/kanan mengikuti avatar, jadi "kiri" ada di sisi kanan layar (sisi bubble jawaban).
const POSE = {
    rest:  { lz: -1.45, lx: 0.05, le: 0.20, lh: 0,   rz: 1.45, rx: 0.05, re: 0.20, rh: 0,   hX: 0,     hY: 0,     hZ: 0 },
    open:  { lz: -1.05, lx: 0.35, le: 1.15, lh: 0.6, rz: 1.05, rx: 0.35, re: 1.15, rh: 0.6, hX: 0.03,  hY: 0,     hZ: 0 },
    point: { lz: -0.55, lx: 0.50, le: 0.30, lh: 0,   rz: 1.45, rx: 0.05, re: 0.25, rh: 0,   hX: 0,     hY: 0.22,  hZ: 0.04 },
    beat:  { lz: -1.30, lx: 0.15, le: 0.35, lh: 0.2, rz: 1.00, rx: 0.40, re: 1.10, rh: 0.3, hX: 0.04,  hY: -0.05, hZ: 0 },
    ask:   { lz: -1.00, lx: 0.30, le: 1.00, lh: 0.9, rz: 1.00, rx: 0.30, re: 1.00, rh: 0.9, hX: -0.03, hY: 0,     hZ: -0.15 },
    think: { lz: -1.45, lx: 0.05, le: 0.20, lh: 0,   rz: 1.05, rx: 0.50, re: 1.90, rh: 0,   hX: -0.08, hY: 0.20,  hZ: 0.12 },
    cheer: { lz: 0.55,  lx: 0.10, le: 0.45, lh: 0,   rz: -0.55, rx: 0.10, re: 0.45, rh: 0,  hX: -0.10, hY: 0,     hZ: 0 },
};

// Gestur dasar tiap state, dan pemetaan dari petunjuk gestur backend.
const STATE_GESTURE = { IDLE: 'rest', THINKING: 'think', EXPLAIN: 'open', QUESTION: 'ask', ENCOURAGE: 'open', CELEBRATE: 'cheer' };
const HINT_GESTURE = { point: 'point', open_hand: 'open' };

// Urutan gestur saat bicara, berganti tiap kalimat atau tiap ±3 detik, sesuai jenis respons.
const GESTURE_SETS = {
    EXPLAIN_CONCEPT:     ['open', 'beat', 'open', 'point'],
    SHOW_EXAMPLE:        ['point', 'open', 'beat'],
    GIVE_HINT:           ['point', 'beat', 'open'],
    REQUEST_REVISION:    ['point', 'open', 'beat'],
    ASK_QUESTION:        ['ask', 'open'],
    ASK_REFLECTION:      ['ask', 'open'],
    INCREASE_DIFFICULTY: ['open', 'beat'],
    DECREASE_DIFFICULTY: ['open', 'beat'],
};

const EXPRESSIONS = {
    neutral: {},
    supportive: { relaxed: 0.6 },
    curious: { surprised: 0.25 },
    happy: { happy: 0.8 },
};
const EXPR_KEYS = ['happy', 'relaxed', 'surprised'];

const avatar = {
    vrm: null,
    state: 'IDLE',
    gesture: 'rest',          // gestur dasar saat tidak bicara
    cur: { ...POSE.rest },    // nilai pose yang sedang ditampilkan (sudah dihaluskan)
    expr: Object.fromEntries(EXPR_KEYS.map((k) => [k, 0])),
    exprTarget: {},
    speaking: false,
    amp: 0,                   // 0..1, seberapa aktif gerak saat bicara
    script: [],               // jadwal gestur selama bicara: [{ g, from, to }]

    set(state = 'IDLE', gesture = 'none', expression = 'neutral') {
        this.state = state;
        this.gesture = HINT_GESTURE[gesture] ?? STATE_GESTURE[state] ?? 'rest';
        this.exprTarget = EXPRESSIONS[expression] ?? {};
    },
};

function initStage() {
    const canvas = $('#avatar-canvas');
    const stage = canvas.parentElement;   // .stage = layar penuh
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(28, 1, 0.1, 20);
    // Bingkai setengah badan; bagian pinggang tertutup kotak input seperti di desain Canva.
    camera.position.set(0, 1.2, 1.95);
    camera.lookAt(0, 1.2, 0);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xaec3cc, 1.1));
    const key = new THREE.DirectionalLight(0xffffff, 1.6);
    key.position.set(1, 2, 2);
    scene.add(key);

    // Bingkai otomatis dari tinggi avatar: kepala di bagian atas, pinggang tertutup kotak input.
    const frame = () => {
        const vrm = avatar.vrm;
        if (!vrm) return;
        const head = new THREE.Vector3(), hips = new THREE.Vector3();
        vrm.humanoid.getNormalizedBoneNode('head').getWorldPosition(head);
        vrm.humanoid.getNormalizedBoneNode('hips').getWorldPosition(hips);
        const body = Math.max(head.y - hips.y, 0.3);
        const bottom = hips.y - 0.1 * body, top = head.y + 0.45 * body;
        const cy = (top + bottom) / 2;
        const t = Math.tan(THREE.MathUtils.degToRad(camera.fov / 2));
        const dist = Math.max((top - bottom) / 2 / t, (0.55 / camera.aspect) / t);
        camera.position.set(0, cy, dist);
        camera.lookAt(0, cy, 0);
    };

    const resize = () => {
        const { clientWidth: w, clientHeight: h } = stage;
        if (!w || !h) return;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        frame();
    };
    new ResizeObserver(resize).observe(stage);
    resize();

    const loader = new GLTFLoader();
    loader.register((parser) => new VRMLoaderPlugin(parser));
    loader.load(
        body.dataset.avatarUrl,
        (gltf) => {
            const vrm = gltf.userData.vrm;
            VRMUtils.rotateVRM0(vrm);   // model VRM 0.x dihadapkan ke kamera
            scene.add(vrm.scene);
            avatar.vrm = vrm;
            vrm.scene.updateMatrixWorld(true);
            frame();
            $('#avatar-loading').hidden = true;
        },
        undefined,
        () => { $('#avatar-loading').textContent = 'Avatar tidak ditemukan di public/avatars/tutor.vrm'; }
    );

    const clock = new THREE.Clock();
    let blinkAt = 3;

    renderer.setAnimationLoop(() => {
        const dt = Math.min(clock.getDelta(), 0.05);
        const t = clock.elapsedTime;
        const vrm = avatar.vrm;
        if (vrm) animate(vrm, dt, t);
        renderer.render(scene, camera);

        if (vrm && t > blinkAt) {
            vrm.expressionManager?.setValue('blink', 1);
            setTimeout(() => vrm.expressionManager?.setValue('blink', 0), 140);
            blinkAt = t + 2.5 + Math.random() * 3;
        }
    });
}

// Gerak tambahan (osilasi) saat bicara, ditambahkan di atas pose dasar.
function sway(g, t) {
    const s = (f, p = 0) => Math.sin(t * f + p);
    const o = { lz: 0, lx: 0, le: 0, lh: 0, rz: 0, rx: 0, re: 0, rh: 0, hX: 0, hY: 0, hZ: 0 };
    switch (g) {
        case 'open':
            o.le = 0.14 * s(3.1); o.re = 0.14 * s(3.1, 1.3);
            o.lx = 0.07 * s(2.3); o.rx = 0.07 * s(2.3, 0.8);
            o.lh = 0.3 * s(3.7);  o.rh = 0.3 * s(3.7, 1.0);
            break;
        case 'point':
            o.le = 0.10 * s(3.0); o.lx = 0.06 * s(2.6); o.lz = 0.05 * s(2.1);
            break;
        case 'beat':
            o.re = 0.30 * s(5.4); o.rx = 0.10 * s(5.4, 0.4); o.rh = 0.30 * s(5.4, 0.8);
            o.le = 0.06 * s(2.0);
            break;
        case 'ask':
            o.le = 0.09 * s(2.6); o.re = 0.09 * s(2.6, 1.1);
            o.lh = 0.25 * s(3.2); o.rh = 0.25 * s(3.2, 0.7);
            o.hZ = 0.05 * s(1.9);
            break;
        case 'cheer':
            o.lz = 0.18 * s(6.5); o.rz = -0.18 * s(6.5, 0.5);
            break;
    }
    o.hX += 0.05 * s(4.1);   // anggukan halus mengikuti ritme bicara
    o.hY += 0.07 * s(1.6);
    return o;
}

function currentGesture() {
    if (avatar.speaking && avatar.script.length) {
        const now = performance.now();
        const seg = avatar.script.find((x) => now >= x.from && now < x.to);
        if (seg) return seg.g;
    }
    return avatar.gesture;
}

function animate(vrm, dt, t) {
    const k = 1 - Math.exp(-7 * dt);   // pelembutan perpindahan pose
    const bone = (n) => vrm.humanoid.getNormalizedBoneNode(n);
    const g = currentGesture();
    const target = POSE[g] ?? POSE.rest;
    const c = avatar.cur;

    for (const key in target) c[key] += (target[key] - c[key]) * k;

    avatar.amp += ((avatar.speaking ? 1 : 0) - avatar.amp) * (1 - Math.exp(-5 * dt));
    const amp = g === 'cheer' ? 1 : avatar.amp;
    const o = sway(g, t);
    const v = (key) => c[key] + o[key] * amp;

    bone('leftUpperArm')?.rotation.set(-FWD * v('lx'), 0, v('lz'));
    bone('rightUpperArm')?.rotation.set(-FWD * v('rx'), 0, v('rz'));
    bone('leftLowerArm')?.rotation.set(0, -BEND * v('le'), 0);
    bone('rightLowerArm')?.rotation.set(0, BEND * v('re'), 0);
    bone('leftHand')?.rotation.set(PALM * v('lh'), 0, 0);
    bone('rightHand')?.rotation.set(-PALM * v('rh'), 0, 0);
    bone('head')?.rotation.set(v('hX'), v('hY'), v('hZ'));
    bone('spine')?.rotation.set(Math.sin(t * 1.4) * 0.012, Math.sin(t * 1.1) * 0.03 * avatar.amp, 0);   // napas dan goyang halus

    const em = vrm.expressionManager;
    if (em) {
        for (const key of EXPR_KEYS) {
            avatar.expr[key] += ((avatar.exprTarget[key] ?? 0) - avatar.expr[key]) * k;
            em.setValue(key, avatar.expr[key]);
        }
        // mulut: beberapa bentuk vokal bergantian supaya terlihat seperti berbicara
        em.setValue('aa', avatar.amp * Math.max(0, Math.sin(t * 9.0)) * 0.55);
        em.setValue('oh', avatar.amp * Math.max(0, Math.sin(t * 6.5 + 1.0)) * 0.35);
        em.setValue('ih', avatar.amp * Math.max(0, Math.sin(t * 11 + 2.0)) * 0.25);
    }
    vrm.update(dt);
}

/* ---------- Bicara (tanpa suara: gerak bibir dan tangan) ---------- */

let talkTimer;

function stopTalking() {
    clearTimeout(talkTimer);
    avatar.speaking = false;
    avatar.script = [];
}

// Durasi ditaksir dari panjang teks. Jawaban dipecah per kalimat (dan per ±3 detik untuk kalimat panjang),
// tiap potongan mendapat gestur berbeda dari GESTURE_SETS sesuai jenis respons.
function talk(text, action, done) {
    stopTalking();
    const total = Math.min(25000, Math.max(1500, text.length * 55));
    const set = GESTURE_SETS[action] ?? GESTURE_SETS.EXPLAIN_CONCEPT;
    const sentences = (text.match(/[^.!?\n]+[.!?]*/g) ?? [text]).map((x) => x.trim()).filter(Boolean);
    const sum = sentences.reduce((n, x) => n + x.length, 0) || 1;

    let at = performance.now(), idx = 0;
    for (const sentence of sentences) {
        const dur = total * sentence.length / sum;
        const parts = Math.max(1, Math.round(dur / 3000));
        for (let j = 0; j < parts; j++) {
            const last = j === parts - 1;
            const g = last && sentence.endsWith('?') ? 'ask' : set[idx++ % set.length];
            avatar.script.push({ g, from: at + dur * j / parts, to: at + dur * (j + 1) / parts });
        }
        at += dur;
    }

    avatar.speaking = true;
    talkTimer = setTimeout(() => { stopTalking(); done(); }, total);
}

/* ---------- Chat ---------- */

const GREETING = 'Halo! Tanyakan apa saja soal membuat grafik yang jelas, misalnya warna, fokus, atau memilih jenis grafik.';
const log = $('#log'), form = $('#ask-form'), input = $('#question'), send = $('#send');
const caption = $('#caption');

function setCaption(text, isError = false) {
    caption.textContent = text;
    caption.classList.toggle('error', isError);
}

function addMessage(text, cls) {
    const li = document.createElement('li');
    li.className = `msg ${cls}`;
    li.textContent = text;
    log.append(li);
    log.scrollTop = log.scrollHeight;
}

/* ---------- Sidebar: panel ---------- */

const panel = $('#panel');
let activePanel = null;

function openPanel(name) {
    activePanel = activePanel === name ? null : name;
    panel.hidden = !activePanel;
    panel.querySelectorAll('[data-panel]').forEach((el) => { el.hidden = el.dataset.panel !== activePanel; });
    document.querySelectorAll('.nav [data-open]').forEach((b) => {
        const on = b.dataset.open === activePanel;
        b.setAttribute('aria-pressed', on);
        b.classList.toggle('on', on);
    });
    if (activePanel === 'history') log.scrollTop = log.scrollHeight;
}

document.querySelectorAll('.nav [data-open]').forEach((b) =>
    b.addEventListener('click', () => openPanel(b.dataset.open))
);
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && activePanel) openPanel(activePanel);
});

/* ---------- Percakapan baru ---------- */

$('#new-chat').addEventListener('click', () => {
    if (send.disabled) return;
    log.replaceChildren();
    setCaption(GREETING);
    $('#starters').hidden = false;
    stopTalking();
    avatar.set('IDLE');
    if (activePanel) openPanel(activePanel);
    input.focus();
});

/* ---------- Kirim pertanyaan ---------- */

async function ask(question) {
    if (send.disabled) return;
    const mode = body.dataset.mode;
    $('#starters').hidden = true;
    addMessage(question, 'user');
    setCaption('Sedang berpikir…');
    send.disabled = true;
    if (mode === 'avatar') { stopTalking(); avatar.set('THINKING'); }

    try {
        const res = await fetch('/tutor/ask', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ question, ui_mode: mode }),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message ?? 'Terjadi kesalahan.');

        addMessage(data.feedback, 'bot');
        setCaption(data.feedback);

        if (mode === 'avatar') {
            const { state, gesture, expression } = data.avatar;
            avatar.set(state, gesture, expression);
            talk(data.feedback, data.action, () => avatar.set('IDLE'));
        }
    } catch (e) {
        addMessage(e.message, 'error');
        setCaption(e.message, true);
        avatar.set('IDLE');
    } finally {
        send.disabled = false;
        input.focus();
    }
}

form.addEventListener('submit', (e) => {
    e.preventDefault();
    const q = input.value.trim();
    if (!q) return;
    input.value = '';
    ask(q);
});

input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); }
});

document.querySelectorAll('#starters button').forEach((b) =>
    b.addEventListener('click', () => ask(b.textContent))
);

document.querySelectorAll('[data-q]').forEach((b) =>
    b.addEventListener('click', () => {
        if (send.disabled) return;
        if (activePanel) openPanel(activePanel);
        ask(b.dataset.q);
    })
);

document.querySelectorAll('input[name="mode"]').forEach((r) =>
    r.addEventListener('change', () => {
        body.dataset.mode = r.value;
        if (r.value === 'text') stopTalking();
    })
);

initStage();