/* Land Istanbul — 3D hero (owner design, 14 Dec 2026, three.js r128) + compact inquiry card.
   Mobile: fewer buildings, capped pixel ratio, no antialias on small screens, labels kept clear of the text,
   swipe to change scene, rendering paused when the hero is off screen or the tab is hidden.
   Speed (15 Dec 2026, PageSpeed mobile TBT 2.75 s / Speed Index 17 s): the page first shows the slides on a light CSS
   background (no three.js). three.js loads only after the visitor interacts or ~3.5 s after the page has loaded, the
   scenes are built in separate small tasks, and the canvas fades in. Phones render at most ~30 frames a second. */
(function () {
'use strict';

/* ================= INQUIRY CARD ================= */
var inq = document.getElementById('li-inq');
var lastFocus = null;
function openInquiry(interest) {
  if (!inq) return;
  if (typeof window.closeMobile === 'function') { try { window.closeMobile(); } catch (e) {} }
  var ov = document.getElementById('modal-overlay');
  if (ov && ov.classList.contains('open')) { ov.classList.remove('open'); }
  if (interest) { var sel = inq.querySelector('select[name="interest"]'); if (sel) sel.value = interest; }
  lastFocus = document.activeElement;
  inq.classList.add('open'); inq.setAttribute('aria-hidden', 'false');
  document.body.classList.add('li-inq-on');
  if (window.innerWidth > 768) setTimeout(function () { var f = inq.querySelector('input'); if (f) f.focus({ preventScroll: true }); }, 380);
  if (typeof window.gtag === 'function') window.gtag('event', 'open_inquiry', { interest: interest || '' });
}
function closeInquiry() {
  if (!inq) return;
  inq.classList.remove('open'); inq.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('li-inq-on');
  document.body.style.overflow = '';
  if (lastFocus && lastFocus.focus) { try { lastFocus.focus({ preventScroll: true }); } catch (e) {} }
}
window.openInquiry = openInquiry;
if (inq) {
  inq.querySelectorAll('[data-inq-close]').forEach(function (b) { b.addEventListener('click', closeInquiry); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && inq.classList.contains('open')) closeInquiry(); });
  function interestFromModal() {
    var t = ((document.getElementById('modal-title') || {}).textContent || '').toLowerCase();
    if (t.indexOf('citizen') > -1) return 'Citizenship Program';
    if (t.indexOf('land') > -1) return 'Land Investment';
    if (t.indexOf('residential') > -1 || t.indexOf('apartment') > -1) return 'Residential Property';
    return 'Consultancy';
  }
  // "Contact Us" (nav button, mobile menu), service modal CTA and [data-inquiry] buttons open the card.
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a.nav-btn[href="#contact"], #mobile-menu a[href="#contact"], a.modal-cta, [data-inquiry]');
    if (!a) return;
    e.preventDefault(); e.stopPropagation();
    var interest = a.getAttribute('data-inquiry') || (a.classList.contains('modal-cta') ? interestFromModal() : '');
    if (typeof window.showMain === 'function' && document.getElementById('main-page') && document.getElementById('main-page').style.display === 'none') { try { window.showMain(); } catch (er) {} }
    openInquiry(interest);
  }, true);
  if (location.hash === '#inquiry') setTimeout(function () { openInquiry(''); }, 600);
}

/* ================= 3D HERO ================= */
var root = document.getElementById('home');
if (!root || !root.classList.contains('li3d')) return;
var slidesEl = root.querySelectorAll('.li3d-slide');
var progBtns = root.querySelectorAll('.li3d-progress button');
var veil = root.querySelector('.li3d-veil');
var MOBILE = window.matchMedia('(max-width: 819px)').matches || window.matchMedia('(pointer: coarse)').matches;
var REDUCED = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var SAVE_DATA = !!(navigator.connection && navigator.connection.saveData);
var THREE_URL = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';

var CONFIG = {
  duration: REDUCED ? 12000 : 8000,
  pins: [
    { name: 'Esenyurt', price: '$50,000', x: -16, y: 0.5 },
    { name: 'Başakşehir', price: '$95,000', x: -10, y: 5 },
    { name: 'Şişli', price: '$180,000', x: -1.8, y: 2.6 },
    { name: 'Kadıköy', price: '$160,000', x: 2.2, y: -3.2 },
    { name: 'Ataşehir', price: '$130,000', x: 6, y: -1.4 },
    { name: 'Pendik', price: '$75,000', x: 13, y: -4.8 }
  ],
  plots: [
    { i: 6, name: 'Plot A-07', info: '1,250 m² · Zoned', price: '$30,000' },
    { i: 13, name: 'Plot B-14', info: '2,400 m² · Title deed ready', price: '$58,000' },
    { i: 3, name: 'Plot A-04', info: '900 m² · Sea view', price: '$42,000' }
  ]
};

function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }
function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
function easeInOut(t) { return t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
function countUp(el) {
  var to = +el.getAttribute('data-to'), t0 = performance.now();
  if (REDUCED) { el.textContent = '$' + to.toLocaleString('en-US'); return; }
  (function step(now) { var p = easeOut(clamp((now - t0) / 1300, 0, 1)); el.textContent = '$' + Math.round(to * p).toLocaleString('en-US'); if (p < 1) requestAnimationFrame(step); })(t0);
}
function later(fn) { (window.requestIdleCallback || function (f) { return setTimeout(f, 1); })(fn, { timeout: 300 }); }

/* Buttons and arrows talk to whichever mode is active: the light slide rotator first, the 3D scene once it is ready. */
var mode = null;
progBtns.forEach(function (b) { b.addEventListener('click', function () { if (mode) mode.go(+b.getAttribute('data-go')); }); });
root.querySelectorAll('[data-step]').forEach(function (b) { b.addEventListener('click', function () { if (mode) mode.step(+b.getAttribute('data-step')); }); });

/* Light mode (also the fallback without WebGL): slides rotate on a timer, the progress bar is a CSS transition. */
function rotator() {
  var cur = 0, timer = null, D = CONFIG.duration, stopped = false;
  function bars() {
    progBtns.forEach(function (b, k) {
      var i = b.querySelector('i'); b.classList.toggle('on', k === cur);
      i.style.transition = 'none'; i.style.width = k < cur ? '100%' : '0';
      if (k === cur) { void i.offsetWidth; i.style.transition = 'width ' + D + 'ms linear'; i.style.width = '100%'; }
    });
  }
  function show(i) {
    if (stopped) return;
    cur = (i + 3) % 3;
    slidesEl.forEach(function (s, k) { s.classList.toggle('active', k === cur); });
    bars();
    var b = slidesEl[cur].querySelector('[data-to]'); if (b) countUp(b);
    clearTimeout(timer); timer = setTimeout(function () { show(cur + 1); }, D);
  }
  return {
    go: function (i) { if (i !== cur) show(i); }, step: function (d) { show(cur + d); },
    start: function () { show(0); },
    stop: function () { stopped = true; clearTimeout(timer); progBtns.forEach(function (b) { b.querySelector('i').style.transition = 'none'; }); return cur; }
  };
}
mode = rotator();
root.classList.add('pre');
mode.start();

/* Start the 3D scene later: on the first interaction, or about 3.5 s after the page has loaded. */
var started = false;
var TRIGGERS = ['pointerdown', 'keydown', 'wheel', 'touchstart']; // not 'scroll': page scripts scroll on load
function start3D() {
  if (started) return; started = true;
  TRIGGERS.forEach(function (ev) { window.removeEventListener(ev, start3D, true); });
  root.removeEventListener('pointerenter', start3D);
  if (window.THREE) { later(init3D); return; }
  var sc = document.createElement('script');
  sc.src = THREE_URL; sc.async = true; sc.crossOrigin = 'anonymous'; sc.referrerPolicy = 'no-referrer';
  sc.onload = function () { later(init3D); };
  sc.onerror = function () { root.classList.remove('pre'); root.classList.add('nogl'); };
  document.head.appendChild(sc);
}
if (!REDUCED && !SAVE_DATA) {
  TRIGGERS.forEach(function (ev) { window.addEventListener(ev, start3D, { capture: true, passive: true }); });
  root.addEventListener('pointerenter', start3D);
  var arm = function () { setTimeout(function () { if (!document.hidden) later(start3D); else document.addEventListener('visibilitychange', function v() { document.removeEventListener('visibilitychange', v); later(start3D); }); }, 3500); };
  if (document.readyState === 'complete') arm(); else window.addEventListener('load', arm);
} else {
  root.classList.remove('pre'); root.classList.add('nogl');
}

function init3D() {
if (!window.THREE) return;
var canvas = root.querySelector('canvas');
var labelsEl = root.querySelector('.li3d-labels');
var renderer;
try { renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: !MOBILE, powerPreference: 'high-performance' }); }
catch (e) { root.classList.remove('pre'); root.classList.add('nogl'); return; }
renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, MOBILE ? 1.5 : 2));

var scene = new THREE.Scene();
scene.background = new THREE.Color(0x06090f);
scene.fog = new THREE.Fog(0x06090f, 28, 78);
var camera = new THREE.PerspectiveCamera(42, 1, 0.1, 160);
scene.add(new THREE.HemisphereLight(0x8fa3c8, 0x0a0a0a, 0.7));
var sun = new THREE.DirectionalLight(0xffe2c4, 0.9); sun.position.set(12, 25, 14); scene.add(sun);

function glowTex() {
  var c = document.createElement('canvas'); c.width = c.height = 64; var g = c.getContext('2d');
  var r = g.createRadialGradient(32, 32, 0, 32, 32, 32); r.addColorStop(0, 'rgba(255,255,255,1)'); r.addColorStop(.25, 'rgba(255,255,255,.7)'); r.addColorStop(1, 'rgba(255,255,255,0)');
  g.fillStyle = r; g.fillRect(0, 0, 64, 64); return new THREE.CanvasTexture(c);
}
var GLOW = glowTex();
function pointsMat(size) { return new THREE.PointsMaterial({ size: size, map: GLOW, vertexColors: true, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending }); }
function inPoly(x, y, p) { var c = false; for (var i = 0, j = p.length - 1; i < p.length; j = i++) { var xi = p[i][0], yi = p[i][1], xj = p[j][0], yj = p[j][1];
  if (((yi > y) !== (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi)) c = !c; } return c; }
function star(g, cx, cy, R, rot) { g.beginPath(); for (var k = 0; k < 10; k++) { var r = k % 2 ? R * .382 : R, a = rot + k * Math.PI / 5; g.lineTo(cx + Math.cos(a) * r, cy + Math.sin(a) * r); } g.closePath(); g.fill(); }
function crescentStar(g, cx, cy, R, color) {
  var c = document.createElement('canvas'); c.width = Math.ceil(R * 3.2); c.height = Math.ceil(R * 2.2); var t = c.getContext('2d');
  var ox = R * 1.05, oy = R * 1.1; t.fillStyle = color;
  t.beginPath(); t.arc(ox, oy, R, 0, 7); t.fill();
  t.globalCompositeOperation = 'destination-out'; t.beginPath(); t.arc(ox + R * .25, oy, R * .8, 0, 7); t.fill();
  t.globalCompositeOperation = 'source-over'; star(t, ox + R * 1.45, oy, R * .5, Math.PI);
  g.drawImage(c, cx - ox, cy - oy);
}
// deterministic random, so the city looks the same on every visit
var seed = 20261214; function rnd() { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; }

var labels = [];
function addLabel(slide, pos, html, delay) { var el = document.createElement('div'); el.className = 'li3d-label';
  el.innerHTML = '<div class="box">' + html + '</div>'; labelsEl.appendChild(el); labels.push({ slide: slide, pos: pos, el: el, delay: delay || 0 }); }

/* ---------- Scene 1: Istanbul map ---------- */
var MAP = new THREE.Group(); scene.add(MAP);
var CIT = new THREE.Group(); CIT.position.set(200, 0, 0); scene.add(CIT);
var LAND = new THREE.Group(); LAND.position.set(400, 0, 0); scene.add(LAND);
var built = [false, false, false];
var pinObjs = [], plots = [];
var passport, ring1, ring2, dust, flagGeo, flagBase;
function buildMap() {
built[0] = true;
var EURO = [[-24,-3],[-16,-2.6],[-12,-3.2],[-8,-2.7],[-4,-3.3],[-1.6,-3.4],[-0.9,-3.0],[-0.8,-2.3],[-2.5,-1.4],[-4.2,-0.4],[-4.4,0],
  [-2.4,-0.9],[-0.6,-1.7],[-0.4,-1],[0.3,0.8],[1.1,2],[0.7,3.6],[0.6,5],[1.4,6.6],[2.1,8],[2.3,10],[2.6,12.5],[-6,13.5],[-14,13],[-24,13.5]];
var ASIA = [[0.1,-4.2],[-0.1,-3.3],[0.4,-1.2],[1.1,0.6],[1.9,2],[1.5,3.6],[1.4,5],[2.2,6.6],[2.9,8],[3.1,10],[3.4,12.5],[8,13.2],[16,12.8],
  [26,13.2],[26,-7.5],[18,-7.2],[13,-6.6],[9,-5.8],[5.5,-5.2],[3,-4.6],[1.2,-4.6]];
var LAND_H = 0.35;
var landMat = new THREE.MeshStandardMaterial({ color: 0x151a23, roughness: .95, metalness: .05 });
[EURO, ASIA].forEach(function (p) {
  var s = new THREE.Shape(); s.moveTo(p[0][0], p[0][1]); for (var i = 1; i < p.length; i++) s.lineTo(p[i][0], p[i][1]); s.closePath();
  var g = new THREE.ExtrudeGeometry(s, { depth: LAND_H, bevelEnabled: false }); g.rotateX(-Math.PI / 2);
  MAP.add(new THREE.Mesh(g, landMat));
  var pts = p.map(function (q) { return new THREE.Vector3(q[0], LAND_H + .01, -q[1]); });
  MAP.add(new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(pts), new THREE.LineBasicMaterial({ color: 0xff2a2a, transparent: true, opacity: .9 })));
});
[[4,-7.5,.55],[5.6,-8.2,.4],[7,-8.8,.35]].forEach(function (o) {
  var m = new THREE.Mesh(new THREE.CylinderGeometry(o[2], o[2], LAND_H, 20), landMat); m.position.set(o[0], LAND_H / 2, -o[1]); MAP.add(m); });
var water = new THREE.Mesh(new THREE.PlaneGeometry(200, 90), new THREE.MeshStandardMaterial({ color: 0x0a1b30, roughness: .35, metalness: .6 }));
water.rotation.x = -Math.PI / 2; water.position.y = .04; MAP.add(water);
var grid = new THREE.GridHelper(200, 200, 0x10243a, 0x0d1c2e); grid.position.y = .06; MAP.add(grid);
(function () {
  var N = MOBILE ? 1300 : 2600, geo = new THREE.BoxGeometry(1, 1, 1); geo.translate(0, .5, 0);
  var inst = new THREE.InstancedMesh(geo, new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: .6, metalness: .25 }), N);
  inst.frustumCulled = false;
  var d = new THREE.Object3D(), col = new THREE.Color(), lp = [], lc = [], k = 0, guard = 0;
  var hubs = [[-1,4.5],[5.5,-1.5],[-2.5,-2.2]];
  while (k < N && guard++ < 200000) {
    var x = -24 + rnd() * 50, y = -8 + rnd() * 21;
    if (!(inPoly(x, y, EURO) || inPoly(x, y, ASIA))) continue;
    var dist = Math.hypot(x - .5, y - .5); if (rnd() > Math.exp(-dist / 9) + .07) continue;
    var hub = 0; hubs.forEach(function (h) { hub = Math.max(hub, Math.exp(-Math.hypot(x - h[0], y - h[1]) / 1.6)); });
    var h = .12 + Math.pow(rnd(), 2) * .6 + hub * Math.pow(rnd(), 1.3) * 3.2, w = .16 + rnd() * .22;
    d.position.set(x, LAND_H, -y); d.scale.set(w, h, w * (.8 + rnd() * .5)); d.updateMatrix(); inst.setMatrixAt(k, d.matrix);
    col.setHSL(.6, .15, .1 + rnd() * .08 + hub * .08); inst.setColorAt(k, col);
    var lights = 1 + Math.floor(h * 3); for (var j = 0; j < lights; j++) { lp.push(x + (rnd() - .5) * w, LAND_H + rnd() * h + .02, -y + (rnd() - .5) * w);
      var warm = rnd(); lc.push(1, .65 + warm * .3, .35 + warm * .3); }
    k++;
  }
  inst.count = k; MAP.add(inst);
  var g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.Float32BufferAttribute(lp, 3)); g.setAttribute('color', new THREE.Float32BufferAttribute(lc, 3));
  MAP.add(new THREE.Points(g, pointsMat(MOBILE ? .2 : .16)));
})();
var bridgeMat = new THREE.MeshBasicMaterial({ color: 0xfff1d0 });
[[0.6,1.9,1.5],[0.9,2.1,6],[2.2,3.5,11.5]].forEach(function (b) {
  var len = b[1] - b[0], m = new THREE.Mesh(new THREE.BoxGeometry(len, .05, .12), bridgeMat); m.position.set((b[0] + b[1]) / 2, .75, -b[2]); MAP.add(m);
  [b[0] + .25, b[1] - .25].forEach(function (tx) { var t = new THREE.Mesh(new THREE.BoxGeometry(.06, 1.1, .06), bridgeMat); t.position.set(tx, .6, -b[2]); MAP.add(t); });
});
var pinMat = new THREE.MeshBasicMaterial({ color: 0xff1a1a });
CONFIG.pins.forEach(function (p, i) {
  var g = new THREE.Group(); g.position.set(p.x, LAND_H, -p.y);
  var beam = new THREE.Mesh(new THREE.CylinderGeometry(.035, .035, 3, 8), pinMat); beam.position.y = 1.5; g.add(beam);
  var head = new THREE.Mesh(new THREE.SphereGeometry(.17, 16, 12), pinMat); head.position.y = 3.05; g.add(head);
  var ring = new THREE.Mesh(new THREE.RingGeometry(.28, .36, 40), new THREE.MeshBasicMaterial({ color: 0xff1a1a, transparent: true, side: THREE.DoubleSide }));
  ring.rotation.x = -Math.PI / 2; ring.position.y = .02; g.add(ring);
  MAP.add(g); pinObjs.push({ g: g, ring: ring, phase: i * .7 });
  addLabel(0, new THREE.Vector3(p.x, LAND_H + 3.45, -p.y), '<span class="n">' + p.name + '</span><span class="p"><small>from</small>' + p.price + '</span>', .6);
});

}

/* ---------- Scene 2: citizenship (passport + flag) ---------- */
function buildCit() {
built[1] = true;
var passCanvas = document.createElement('canvas'); passCanvas.width = 512; passCanvas.height = 720;
function drawPassport() { var g = passCanvas.getContext('2d');
  var gr = g.createLinearGradient(0, 0, 512, 720); gr.addColorStop(0, '#86121f'); gr.addColorStop(1, '#4b0710'); g.fillStyle = gr; g.fillRect(0, 0, 512, 720);
  var s2 = 7; for (var i = 0; i < 5000; i++) { s2 = (s2 * 16807) % 2147483647; var a = s2 / 2147483647; s2 = (s2 * 16807) % 2147483647; var b = s2 / 2147483647;
    g.fillStyle = 'rgba(0,0,0,' + (a * .09) + ')'; g.fillRect(b * 512, ((i * 7919) % 720), 2, 2); }
  var gold = '#e7c46c'; g.fillStyle = gold; g.textAlign = 'center';
  g.font = '700 34px "Roboto Condensed",Arial'; g.fillText('TÜRKİYE CUMHURİYETİ', 256, 108);
  g.font = '700 20px "Roboto Condensed",Arial'; g.fillText('REPUBLIC OF TÜRKİYE', 256, 142);
  crescentStar(g, 236, 365, 92, gold);
  g.font = '900 46px "Roboto Condensed",Arial'; g.fillText('PASAPORT', 256, 560);
  g.font = '700 24px "Roboto Condensed",Arial'; g.fillText('PASSPORT', 256, 596);
  g.strokeStyle = gold; g.lineWidth = 3; g.strokeRect(226, 632, 60, 40); g.beginPath(); g.arc(256, 652, 11, 0, 7); g.stroke();
  g.strokeStyle = 'rgba(231,196,108,.35)'; g.lineWidth = 2; g.strokeRect(22, 22, 468, 676); }
drawPassport();
var passTex = new THREE.CanvasTexture(passCanvas);
if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { drawPassport(); passTex.needsUpdate = true; });
var cover = new THREE.MeshStandardMaterial({ color: 0x5c0b15, roughness: .55, metalness: .15 });
var pages = new THREE.MeshStandardMaterial({ color: 0xf0e8d6, roughness: .9 });
passport = new THREE.Mesh(new THREE.BoxGeometry(3.4, 4.8, .32),
  [pages, cover, pages, pages, new THREE.MeshStandardMaterial({ map: passTex, roughness: .5, metalness: .2 }), cover]);
passport.position.set(0, 3.6, 0); CIT.add(passport);
var flagCanvas = document.createElement('canvas'); flagCanvas.width = 600; flagCanvas.height = 400;
(function () { var g = flagCanvas.getContext('2d'); g.fillStyle = '#E30A17'; g.fillRect(0, 0, 600, 400); crescentStar(g, 200, 200, 100, '#ffffff'); })();
flagGeo = new THREE.PlaneGeometry(10, 6.67, MOBILE ? 24 : 48, MOBILE ? 12 : 24); flagBase = flagGeo.attributes.position.array.slice();
var flag = new THREE.Mesh(flagGeo, new THREE.MeshStandardMaterial({ map: new THREE.CanvasTexture(flagCanvas), side: THREE.DoubleSide, roughness: .8 }));
flag.position.set(3.5, 4.4, -7); CIT.add(flag);
var goldMat = new THREE.MeshBasicMaterial({ color: 0xe7c46c, transparent: true, opacity: .8 });
ring1 = new THREE.Mesh(new THREE.TorusGeometry(3.7, .022, 8, 160), goldMat); ring1.position.copy(passport.position); CIT.add(ring1);
ring2 = new THREE.Mesh(new THREE.TorusGeometry(4.4, .014, 8, 160), goldMat); ring2.position.copy(passport.position); CIT.add(ring2);
dust = (function () { var p = [], c = []; for (var i = 0; i < 700; i++) { var r = 4 + rnd() * 7, a = rnd() * Math.PI * 2, b = (rnd() - .5) * Math.PI;
  p.push(Math.cos(a) * Math.cos(b) * r, 3.6 + Math.sin(b) * r * .7, Math.sin(a) * Math.cos(b) * r); var k = .6 + rnd() * .4; c.push(k, k * .78, k * .42); }
  var g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.Float32BufferAttribute(p, 3)); g.setAttribute('color', new THREE.Float32BufferAttribute(c, 3));
  var pts = new THREE.Points(g, pointsMat(.14)); CIT.add(pts); return pts; })();
var goldLight = new THREE.PointLight(0xffd27a, 1.6, 26); goldLight.position.set(3, 7, 7); CIT.add(goldLight);
var redLight = new THREE.PointLight(0xff2030, 1.2, 22); redLight.position.set(-5, 2, 4); CIT.add(redLight);

}

/* ---------- Scene 3: land ---------- */
function buildLand() {
built[2] = true;
function H(x, z) { var d = Math.hypot(x, z); var h = 1.5 * Math.sin(x * .18 + 1) * Math.cos(z * .16) + .55 * Math.sin(x * .45 + z * .3) + .25 * Math.cos(z * .7 - x * .2);
  return h * (.3 + .7 * smooth(7, 17, d)); }
(function () {
  var seg = MOBILE ? 90 : 140;
  var g = new THREE.PlaneGeometry(70, 70, seg, seg); g.rotateX(-Math.PI / 2);
  var pos = g.attributes.position, cols = [], lo = new THREE.Color(0x1d2619), hi = new THREE.Color(0x4a4630), c = new THREE.Color();
  for (var i = 0; i < pos.count; i++) { var x = pos.getX(i), z = pos.getZ(i), h = H(x, z); pos.setY(i, h); c.copy(lo).lerp(hi, clamp((h + 1.8) / 3.6, 0, 1)); cols.push(c.r, c.g, c.b); }
  g.setAttribute('color', new THREE.Float32BufferAttribute(cols, 3)); g.computeVertexNormals();
  LAND.add(new THREE.Mesh(g, new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 1, flatShading: true })));
  var w = new THREE.Mesh(g, new THREE.MeshBasicMaterial({ color: 0x5d7a52, wireframe: true, transparent: true, opacity: .12 })); w.position.y = .01; LAND.add(w);
  var rp = []; for (var z = -34; z <= 34; z += .5) { var x2 = -11.5 + Math.sin(z * .15) * 1.6; rp.push(new THREE.Vector3(x2, H(x2, z) + .08, z)); }
  LAND.add(new THREE.Line(new THREE.BufferGeometry().setFromPoints(rp), new THREE.LineBasicMaterial({ color: 0xe0d2a8, transparent: true, opacity: .7 })));
  var NT = MOBILE ? 220 : 420, tg = new THREE.ConeGeometry(.28, 1, 6); tg.translate(0, .5, 0);
  var trees = new THREE.InstancedMesh(tg, new THREE.MeshStandardMaterial({ color: 0x22402a, roughness: .9, flatShading: true }), NT); trees.frustumCulled = false;
  var d = new THREE.Object3D(), n = 0;
  while (n < NT) { var tx = (rnd() - .5) * 60, tz = (rnd() - .5) * 60; if (Math.abs(tx) < 10.5 && Math.abs(tz) < 8.6) continue; if (Math.abs(tx + 11.5 - Math.sin(tz * .15) * 1.6) < 1) continue;
    var s = .7 + rnd() * .9; d.position.set(tx, H(tx, tz), tz); d.scale.set(s, s * (1 + rnd() * .6), s); d.updateMatrix(); trees.setMatrixAt(n++, d.matrix); }
  LAND.add(trees);
})();
var S = 3.2, GAP = 3.7, hiIdx = {};
CONFIG.plots.forEach(function (p) { hiIdx[p.i] = p; });
for (var pi = 0; pi < 20; pi++) {
  var cx = (pi % 5 - 2) * GAP, cz = (Math.floor(pi / 5) - 1.5) * GAP, hiP = hiIdx[pi];
  var op = [], steps = 12, corners = [[-1,-1],[1,-1],[1,1],[-1,1],[-1,-1]];
  for (var e = 0; e < 4; e++) for (var s2 = 0; s2 < steps; s2++) { var t = s2 / steps, ax = corners[e][0] + (corners[e + 1][0] - corners[e][0]) * t, az = corners[e][1] + (corners[e + 1][1] - corners[e][1]) * t;
    var px = cx + ax * S / 2, pz = cz + az * S / 2; op.push(new THREE.Vector3(px, H(px, pz) + .07, pz)); }
  op.push(op[0].clone());
  var lg = new THREE.BufferGeometry().setFromPoints(op); lg.setDrawRange(0, 0);
  var line = new THREE.Line(lg, new THREE.LineBasicMaterial({ color: hiP ? 0xff2a2a : 0xffffff, transparent: true, opacity: hiP ? 1 : .55 })); LAND.add(line);
  var fg = new THREE.PlaneGeometry(S, S, 6, 6); fg.rotateX(-Math.PI / 2); var fp = fg.attributes.position;
  for (var v = 0; v < fp.count; v++) { var fx = cx + fp.getX(v), fz = cz + fp.getZ(v); fp.setXYZ(v, fx, H(fx, fz) + .05, fz); }
  var fill = new THREE.Mesh(fg, new THREE.MeshBasicMaterial({ color: hiP ? 0xff1a1a : 0xffffff, transparent: true, opacity: 0, depthWrite: false })); LAND.add(fill);
  var beam = null;
  if (hiP) { var bg = new THREE.BoxGeometry(S * .96, 4, S * .96); bg.translate(0, 2, 0);
    beam = new THREE.Mesh(bg, new THREE.MeshBasicMaterial({ color: 0xff1a1a, transparent: true, opacity: .1, depthWrite: false, blending: THREE.AdditiveBlending }));
    beam.position.set(cx, H(cx, cz), cz); beam.scale.y = .001; LAND.add(beam);
    addLabel(2, new THREE.Vector3(400 + cx, H(cx, cz) + 4.6, cz), '<span class="n">' + hiP.name + '</span><span class="p"><small>from</small>' + hiP.price + '</span><span class="i">' + hiP.info + '</span>', 1.6); }
  plots.push({ line: line, fill: fill, beam: beam, hi: !!hiP, total: op.length, delay: .35 + pi * .06 });
}

}
var BUILD = [buildMap, buildCit, buildLand];
function smooth(a, b, x) { var t = clamp((x - a) / (b - a), 0, 1); return t * t * (3 - 2 * t); }
function ensure(i) { if (!built[i]) BUILD[i](); }

/* ---------- Camera & flow ---------- */
var GROUPS = [MAP, CIT, LAND], D = CONFIG.duration / 1000;
var RIGS = [
  function (t) { var p = easeInOut(clamp(t / (D * .95), 0, 1)), i = easeOut(clamp(t / 1.8, 0, 1)), x = -15 + 27 * p; return [x, 19 - 6 * i, 17 - 2 * i, x + 1, 0, -1.5]; },
  function (t) { var i = easeOut(clamp(t / 2.2, 0, 1)); return [200 + Math.sin(t * .4) * 1.4, 4 + Math.sin(t * .5) * .3, 17 - 4.5 * i, 200.3, 3.6, 0]; },
  function (t) { var i = easeOut(clamp(t / 2.2, 0, 1)), a = .75 + t * .06, r = 30 - 7 * i; return [400 + Math.sin(a) * r, 15 - 3 * i, Math.cos(a) * r, 400, 0, 0]; }
];
var cur = 0, slideT = 0, time = 0, switching = false, snap = true, running = true;
var camPos = new THREE.Vector3(), camTgt = new THREE.Vector3(), vPos = new THREE.Vector3(), vTgt = new THREE.Vector3(), tmp = new THREE.Vector3(), Y = new THREE.Vector3(0, 1, 0);
var mouse = { x: 0, y: 0 }, sm = { x: 0, y: 0 }, yaw = 0, yawT = 0, drag = null, W = 1, Hh = 1;

function setActive(i) {
  GROUPS.forEach(function (g, k) { g.visible = k === i; });
  slidesEl.forEach(function (s, k) { s.classList.toggle('active', k === i); });
  progBtns.forEach(function (b, k) { b.classList.toggle('on', k === i); });
  var b = slidesEl[i].querySelector('[data-to]'); if (b) countUp(b);
}
function go(i) {
  if (switching) return; i = (i + 3) % 3; switching = true; veil.classList.add('on');
  slidesEl[cur].classList.remove('active');
  setTimeout(function () { ensure(i); cur = i; slideT = 0; snap = true; yawT = yaw = 0; plots.forEach(function (p) { p.line.geometry.setDrawRange(0, 0); });
    setActive(cur); veil.classList.remove('on'); switching = false; }, 460);
}
function resize() {
  W = root.clientWidth; Hh = root.clientHeight; renderer.setSize(W, Hh, false); camera.aspect = W / Hh; camera.fov = W / Hh < 1 ? 62 : 42;
  if (W >= 820) camera.setViewOffset(W, Hh, -W * .17, 0, W, Hh);   // scene to the right, text on the left
  else camera.setViewOffset(W, Hh, 0, Hh * .2, W, Hh);             // phones: scene up, text at the bottom
  camera.updateProjectionMatrix();
}
if (window.ResizeObserver) new ResizeObserver(resize).observe(root); else window.addEventListener('resize', resize);
resize();

function update(dt) {
  var t = slideT;
  var r = RIGS[cur](t); vPos.set(r[0], r[1], r[2]); vTgt.set(r[3], r[4], r[5]);
  if (!drag) yawT *= Math.pow(.25, dt);
  yaw += (yawT - yaw) * (1 - Math.pow(.002, dt));
  sm.x += (mouse.x - sm.x) * (1 - Math.pow(.05, dt)); sm.y += (mouse.y - sm.y) * (1 - Math.pow(.05, dt));
  tmp.copy(vPos).sub(vTgt).applyAxisAngle(Y, yaw); vPos.copy(vTgt).add(tmp);
  vPos.x += sm.x * 1.2; vPos.y -= sm.y * .8;
  if (snap) { camPos.copy(vPos); camTgt.copy(vTgt); snap = false; }
  else { var k = 1 - Math.pow(.02, dt); camPos.lerp(vPos, k); camTgt.lerp(vTgt, k); }
  camera.position.copy(camPos); camera.lookAt(camTgt);

  if (cur === 0) {
    pinObjs.forEach(function (p) { var s = (time * .9 + p.phase) % 1.6 / 1.6; p.ring.scale.setScalar(1 + s * 3); p.ring.material.opacity = (1 - s) * .9;
      p.g.scale.y = Math.max(.001, easeOut(clamp((t - .3) / .8, 0, 1))); });
  } else if (cur === 1) {
    var spin = (1 - easeOut(clamp(t / 1.9, 0, 1))) * Math.PI * 2;
    passport.rotation.set(.08 + Math.sin(time * .5) * .05, spin - .45 + Math.sin(time * .7) * .32, Math.sin(time * .4) * .03);
    passport.position.y = 3.6 + Math.sin(time * 1.2) * .15;
    ring1.rotation.set(1.2 + Math.sin(time * .3) * .2, time * .4, 0); ring2.rotation.set(1.6, -time * .25, .4);
    dust.rotation.y = time * .05;
    var a = flagGeo.attributes.position;
    for (var i = 0; i < a.count; i++) { var x = flagBase[i * 3], y = flagBase[i * 3 + 1]; a.setZ(i, Math.sin(x * .85 - time * 2.6 + y * .25) * .45 * ((x + 5) / 10)); }
    a.needsUpdate = true; flagGeo.computeVertexNormals();
  } else {
    plots.forEach(function (p) { var q = clamp((t - p.delay) / .7, 0, 1);
      p.line.geometry.setDrawRange(0, Math.floor(p.total * easeOut(q)));
      p.fill.material.opacity = p.hi ? (.18 + .12 * Math.sin(time * 3)) * q : .05 * q;
      if (p.beam) { p.beam.scale.y = Math.max(.001, easeOut(clamp((t - 1.3) / 1, 0, 1))); p.beam.material.opacity = .08 + .05 * Math.sin(time * 3); } });
  }
  labels.forEach(function (l) {
    if (l.slide !== cur || switching) { l.el.classList.remove('show'); return; }
    tmp.copy(l.pos).project(camera);
    var x = (tmp.x * .5 + .5) * W, y = (-tmp.y * .5 + .5) * Hh;
    var vis = tmp.z < 1 && x > 40 && x < W - 40 && y > 90 && y < Hh - 90 && t > l.delay;
    if (W >= 820 && x < W * .42) vis = false;                    // keep clear of the text block
    if (W < 820 && (y > Hh * .5 || y < 150 || x < 85 || x > W - 85)) vis = false; // phones: only the upper half
    l.el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) translate(-50%,-100%)';
    l.el.classList.toggle('show', vis);
  });
  progBtns.forEach(function (b, k) { b.querySelector('i').style.width = (k < cur ? 100 : k > cur ? 0 : clamp(t / D, 0, 1) * 100) + '%'; });
}

var last = performance.now(), MIN_DT = MOBILE ? 1 / 32 : 0;
function frame(now) {
  requestAnimationFrame(frame);
  if (!running || document.hidden) { last = now; return; }
  if ((now - last) / 1000 < MIN_DT) return;
  var dt = Math.min((now - last) / 1000, .05); last = now;
  time += dt;
  if (!switching && !drag) { slideT += dt; if (slideT >= D) go(cur + 1); }
  update(dt); renderer.render(scene, camera);
}

root.addEventListener('pointerdown', function (e) {
  if (e.target.closest('a,button')) return;
  drag = { x: e.clientX, y: e.clientY, yaw: yawT, type: e.pointerType }; root.classList.add('dragging');
  if (e.pointerType === 'mouse') { try { root.setPointerCapture(e.pointerId); } catch (_) {} }
});
root.addEventListener('pointermove', function (e) {
  if (e.pointerType !== 'mouse') return;
  var b = root.getBoundingClientRect(); mouse.x = ((e.clientX - b.left) / b.width) * 2 - 1; mouse.y = ((e.clientY - b.top) / b.height) * 2 - 1;
  if (drag) yawT = clamp(drag.yaw - (e.clientX - drag.x) * .004, -.9, .9);
});
function endDrag(e) { if (!drag) return; var dx = e.clientX - drag.x, dy = e.clientY - drag.y;
  if (drag.type !== 'mouse' && Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) go(cur + (dx < 0 ? 1 : -1));
  drag = null; root.classList.remove('dragging'); }
root.addEventListener('pointerup', endDrag); root.addEventListener('pointercancel', function () { drag = null; root.classList.remove('dragging'); });
root.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') mouse.x = mouse.y = 0; });
if (window.IntersectionObserver) new IntersectionObserver(function (en) { running = en[0].isIntersecting; }).observe(root);
document.addEventListener('visibilitychange', function () { last = performance.now(); });
canvas.addEventListener('webglcontextlost', function (e) { e.preventDefault(); running = false; });

/* Hand over from the light rotator: keep the slide the visitor is on, build its scene first, the others in idle time. */
later(function () {
  ensure(0);
  later(function () {
    var from = mode.stop();
    ensure(from);
    cur = from; slideT = 0; snap = true;
    GROUPS.forEach(function (g, k) { g.visible = k === cur; });
    progBtns.forEach(function (b, k) { b.classList.toggle('on', k === cur); });
    mode = { go: function (i) { if (i !== cur) go(i); }, step: function (d) { go(cur + d); } };
    resize(); update(0); renderer.render(scene, camera);
    root.classList.add('ready'); root.classList.remove('pre');
    last = performance.now(); requestAnimationFrame(frame);
    [1, 2].forEach(function (k) { later(function () { ensure(k); }); });
  });
});
}
})();
