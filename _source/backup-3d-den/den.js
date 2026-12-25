/* „Jeden deň v Ese" – 3D model penziónu, čas beží rolovaním */
import * as THREE from 'three';

const section = document.querySelector('[data-day]');
const canvas = section?.querySelector('canvas');

function start() {
  let renderer;
  try { renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true }); }
  catch (e) { section.classList.add('day--static'); return; }

  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(30, 1, .1, 200);

  const mat = (color, extra) => new THREE.MeshStandardMaterial({ color, roughness: .9, flatShading: true, ...extra });
  const M = {
    wall: mat(0xeccf9e), trim: mat(0xf8e5c0), plinth: mat(0x94705c), roof: mat(0x44474e), edge: mat(0x2a2b30),
    wood: mat(0xb97a24), door: mat(0xd8942a), fascia: mat(0x7a4526), paving: mat(0xb9b0a4), brick: mat(0xae7f6c), road: mat(0x8d8b88),
    ground: mat(0x8fae6b), soil: mat(0x6f8a52), pine: mat(0x2f6b45), trunk: mat(0x6b4a2f), slat: mat(0xab9470), stone: mat(0xcfccc4),
    flower: mat(0xd9455f), leaf: mat(0x4d8a3f), pot: mat(0xb8643a), white: mat(0xf7f4ee), car: mat(0x6b4423), dark: mat(0x1f2024),
    hill: mat(0x6f8f86), hill2: mat(0x93ada5), cake: mat(0xdcab5e), bin: mat(0x2f7a45), beacon: mat(0xf08a1c),
  };
  const glass = () => mat(0x34404c, { roughness: .25, metalness: .2, emissive: 0xffc56b, emissiveIntensity: 0 });
  const windows = [];

  function add(geo, m, x = 0, y = 0, z = 0, parent = scene) {
    const o = new THREE.Mesh(geo, m);
    o.position.set(x, y, z);
    o.castShadow = o.receiveShadow = true;
    parent.add(o);
    return o;
  }
  const box = (w, h, d, m, x, y, z, p) => add(new THREE.BoxGeometry(w, h, d), m, x, y, z, p);
  const cyl = (rt, rb, h, s, m, x, y, z, p) => add(new THREE.CylinderGeometry(rt, rb, h, s), m, x, y, z, p);
  const ball = (r, m, x, y, z, p) => add(new THREE.IcosahedronGeometry(r, 0), m, x, y, z, p);
  // trojboký hranol (strecha/štít), hrebeň pozdĺž osi Z
  function prism(w, h, d, m, x, y, z, p) {
    const s = new THREE.Shape();
    s.moveTo(-w / 2, 0); s.lineTo(w / 2, 0); s.lineTo(0, h); s.closePath();
    const g = new THREE.ExtrudeGeometry(s, { depth: d, bevelEnabled: false });
    g.translate(0, 0, -d / 2);
    return add(g, m, x, y, z, p);
  }

  const group = (x = 0, y = 0, z = 0, ry = 0, parent = scene) => {
    const g = new THREE.Group(); g.position.set(x, y, z); g.rotation.y = ry; parent.add(g); return g;
  };
  // mnohouholník v rovine XY vytiahnutý od z0 po z1
  function solid(pts, z0, z1, m, p) {
    const shape = new THREE.Shape(pts.map(([x, y]) => new THREE.Vector2(x, y)));
    const g = new THREE.ExtrudeGeometry(shape, { depth: z1 - z0, bevelEnabled: false });
    return add(g, m, 0, 0, z0, p);
  }
  const slab = (a, b, t, z0, z1, m, p) => solid([a, b, [b[0], b[1] + t], [a[0], a[1] + t]], z0, z1, m, p);
  function textPlane(w, h, px, py, draw) {
    const c = document.createElement('canvas'); c.width = px; c.height = py;
    draw(c.getContext('2d'));
    const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 4;
    return new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshStandardMaterial({ map: t, transparent: true, roughness: .9 }));
  }

  /* terén, dvor a ulica */
  cyl(14, 13.2, 1, 48, M.ground, 0, -.5, 0);
  cyl(13.2, 11.5, 1.2, 48, M.soil, 0, -1.6, 0);
  box(16, .08, 9, M.paving, 0, .04, 1.9);
  box(20, .1, 2.6, M.road, 0, .04, 8.2);
  // tehlový lem dlažby popri stenách
  [[-2.55, 1.3, .35, 7.4], [2.55, .8, .35, 6.6], [0, -2.18, 5.4, .35]].forEach(([x, z, w, d]) => box(w, .04, d, M.brick, x, .1, z));
  [[-1, 1.2], [.7, 2.7], [-.4, .1], [1.2, -1], [-1.5, 3.9]].forEach(([x, z]) => box(.9, .02, .5, M.brick, x, .09, z).rotation.y = .7);

  /* dom v tvare U */
  const house = group();
  // krídlo so štítom: xo = vonkajšia stena, xi = stena do dvora, r = hrebeň
  function wing(s, zFront) {
    const xo = s * 7.5, xi = s * 2.9, r = s * 6;
    const eo = 4, ei = 2.9, top = 6.5, z0 = -7;
    solid([[xo, 0], [xi, 0], [xi, ei], [r, top], [xo, eo]], z0, zFront, M.wall, house);
    const lowO = [xo + s * .3, eo - .5], lowI = [xi - s * .35, ei - .25];
    slab(lowO, [r, top], .16, z0 - .25, zFront + .3, M.roof, house);
    slab([r, top], lowI, .16, z0 - .25, zFront + .3, M.roof, house);
    // drevené podbitie štítu
    slab([lowO[0], lowO[1] - .22], [r, top - .22], .22, zFront, zFront + .24, M.fascia, house);
    slab([r, top - .22], [lowI[0], lowI[1] - .22], .22, zFront, zFront + .24, M.fascia, house);
    solid([[xi, 1.9], [xi, ei], [xi + s * 1.05, ei + .02]], zFront, zFront + .04, M.fascia, house);
    box(4.66, .5, zFront - z0 + .06, M.plinth, s * 5.2, .25, (zFront + z0) / 2, house);
    // zvod
    cyl(.07, .07, 2.7, 6, M.fascia, xi + s * .12, 1.35, zFront + .1, house);
    // snehové zachytávače
    for (let z = zFront - .2; z > -2.4; z -= .7) box(.07, .14, .07, M.edge, s * 3.35, 3.55, z, house);
  }
  wing(-1, 5);
  wing(1, 4);
  // zadné krídlo (profil v osi Z)
  const back = group(0, 0, 0, -Math.PI / 2, house);
  solid([[-7, 0], [-2.5, 0], [-2.5, 2.9], [-4.8, 6.2], [-7, 3.8]], -6, 6, M.wall, back);
  slab([-7.3, 3.4], [-4.8, 6.2], .16, -6, 6, M.roof, back);
  slab([-4.8, 6.2], [-2.15, 2.65], .16, -6, 6, M.roof, back);
  box(5.9, .5, .1, M.plinth, 0, .25, -2.47, house);

  function windowOn(p, x, y, w = .8, h = 1) {
    box(w + .26, h + .26, .06, M.trim, x, y, .02, p);
    box(w + .1, h + .1, .08, M.wood, x, y, .04, p);
    const g = glass(); windows.push(g);
    box(w - .08, h - .08, .1, g, x, y, .05, p);
    box(.05, h, .02, M.wood, x, y, .11, p);
  }
  function doorOn(p, x, ch) {
    box(1.05, 2.15, .06, M.trim, x, 1.07, .02, p);
    box(.82, 1.95, .1, M.door, x, .98, .04, p);
    const g = glass(); windows.push(g);
    box(.48, .8, .12, g, x, 1.45, .05, p);
    box(.1, .18, .1, M.edge, x, 2.35, .08, p);
    box(.8, .04, .35, M.dark, x, .1, .3, p);
    if (!ch) return;
    const l = textPlane(.3, .3, 64, 64, c => { c.fillStyle = '#fff'; c.font = '700 46px sans-serif'; c.textAlign = 'center'; c.textBaseline = 'middle'; c.fillText(ch, 32, 36); });
    l.position.set(x, 1.55, .13); p.add(l);
  }
  // muškáty v okennom truhlíku a v kvetináči
  function flowerBox(p, x) {
    box(1.05, .16, .24, M.edge, x, .98, .14, p);
    for (let i = 0; i < 7; i++) ball(.11, i % 3 ? M.flower : M.leaf, x - .42 + i * .14, 1.12 + (i % 2) * .07, .2, p);
  }
  function pot(p, x) {
    cyl(.19, .13, .32, 7, M.pot, x, .24, .34, p);
    for (let i = 0; i < 7; i++) ball(.12, i % 2 ? M.flower : M.leaf, x + Math.cos(i) * .14, .46 + (i % 3) * .07, .34 + Math.sin(i) * .12, p);
  }

  // ľavá stena dvora (lokálne x = -z)
  const left = group(-2.9, 0, 0, Math.PI / 2);
  [-3.9, -1.2, 1.4].forEach(x => { windowOn(left, x, 1.6); flowerBox(left, x); });
  doorOn(left, -2.5, 'A'); doorOn(left, .1, 'B');
  [-3.2, -.55, 1].forEach(x => pot(left, x));
  // pravá stena dvora (lokálne x = z)
  const right = group(2.9, 0, 0, -Math.PI / 2);
  [.2, 2.4].forEach(x => { windowOn(right, x, 1.6); flowerBox(right, x); });
  doorOn(right, -1.2); pot(right, -.4); pot(right, 3.3);
  // stolička vpravo
  box(.5, .07, .5, M.dark, 1.3, .5, .45, right); box(.5, .5, .06, M.dark, 1.3, .8, .22, right);
  [-.2, .2].forEach(dx => box(.05, .45, .45, M.dark, 1.3 + dx, .28, .45, right));
  // zadná stena: dvere, okno, lavička, kôš
  const rear = group(0, 0, -2.5);
  doorOn(rear, -1.5, 'C'); windowOn(rear, .7, 1.65, 1.05, .9);
  box(1.3, .08, .45, M.fascia, .7, .48, .36, rear); box(1.3, .4, .07, M.fascia, .7, .8, .13, rear);
  [-.55, .55].forEach(dx => box(.08, .45, .4, M.edge, .7 + dx, .25, .36, rear));
  box(.4, .65, .4, M.bin, 2.15, .4, .35, rear);

  // vikier so skosenými bokmi a drevenou lemovkou
  function dormer(x, z, ry, k = 1) {
    const d = group(x, 3.14, z, ry, house); d.scale.setScalar(k);
    solid([[-1.02, 0], [-.52, 1.3], [0, 1.68], [.52, 1.3], [1.02, 0]], -2, -.06, M.roof, d);
    solid([[-.95, 0], [-.48, 1.27], [.48, 1.27], [.95, 0]], -.1, .02, M.fascia, d);
    solid([[-.78, .03], [-.39, 1.12], [.39, 1.12], [.78, .03]], -.05, .05, M.wall, d);
    windowOn(group(0, 0, .04, 0, d), 0, .55, .55, .7);
  }
  [3.5, 1, -1.5].forEach(z => dormer(-2.98, z, Math.PI / 2, 1.16));
  [2.2, -.6].forEach(z => dormer(2.98, z, -Math.PI / 2, 1.16));
  dormer(0, -2.6, 0, 1.2);

  // štíty do ulice
  const gableL = group(0, 0, 5);
  windowOn(gableL, -5.6, 3.7, .75, .95);
  const gableR = group(0, 0, 4);
  windowOn(gableR, 5.9, 3.6, .9, .95); windowOn(gableR, 5.9, 1.5, .9, 1.15);
  const sign = textPlane(1.8, 1.55, 360, 310, c => {
    c.fillStyle = '#c4905f'; c.fillRect(0, 0, 360, 310);
    c.fillStyle = c.strokeStyle = '#fff'; c.textAlign = 'center';
    c.font = '700 54px sans-serif'; c.fillText('Penzión', 180, 62);
    c.lineWidth = 7; c.beginPath(); c.roundRect(50, 90, 260, 150, 30); c.stroke();
    c.font = '34px sans-serif'; c.fillText('★★★', 232, 130);
    c.font = 'italic 700 110px Georgia, serif'; c.fillText('Eso', 180, 218);
    c.font = '26px sans-serif'; c.fillText('ubytovanie · pizza', 180, 285);
  });
  sign.position.set(4.05, 2.55, .06); gableR.add(sign);
  // okná na vonkajších stenách
  const sideL = group(-7.5, 0, 0, -Math.PI / 2), sideR = group(7.5, 0, 0, Math.PI / 2);
  [-4, 0, 3].forEach(x => { windowOn(sideL, x, 1.6); windowOn(sideR, x, 1.6); });

  /* plot s kamennými stĺpikmi a posuvnou bránou */
  const Z = 6.6;
  function pillar(x) { box(.42, 1.35, .42, M.stone, x, .68, Z); box(.52, .12, .52, M.stone, x, 1.41, Z); }
  function slats(p, from, to, y0, h, z) {
    for (let x = from; x <= to; x += .24) box(.17, h, .06, M.slat, x, y0 + h / 2, z, p);
    box(to - from + .2, .08, .09, M.fascia, (from + to) / 2, y0 + h + .03, z, p);
  }
  [-7.8, -5.4, -3.1, 3.3, 5.7, 7.8].forEach(pillar);
  [[-7.5, -5.7], [-5.1, -3.4], [3.6, 5.4], [6, 7.5]].forEach(([a, b]) => { box(b - a + .2, .45, .24, M.stone, (a + b) / 2, .28, Z); slats(scene, a, b, .5, .7, Z); });
  const gate = group();
  slats(gate, -2.8, 2.95, .14, 1.02, Z - .2);
  const beacon = add(new THREE.SphereGeometry(.13, 8, 8), M.beacon, 3.3, 1.6, Z);

  /* stromy a hory */
  [[-10, -3, 1.3], [-9.6, -6, 1], [-10.8, 1, .9], [9.6, -5, 1.2], [9.7, 2.6, 1.15], [8.6, -8, 1.1], [-2.6, -9.6, 1.55], [.2, -9.8, 1.2], [-10.6, 4.5, .7]].forEach(([x, z, s]) => {
    const t = group(x, 0, z); t.scale.setScalar(s);
    cyl(.18, .22, .9, 6, M.trunk, 0, .45, 0, t);
    [[1.3, 1.8, 1.5], [1.05, 1.5, 2.4], [.75, 1.3, 3.2]].forEach(([r, h, y]) => add(new THREE.ConeGeometry(r, h, 7), M.pine, 0, y, 0, t));
  });
  [[-9.4, 3.2], [-9.8, 2.2], [-8.9, 2.5]].forEach(([x, z]) => ball(.8, M.leaf, x, .6, z));
  [[-7, 4.4, 5, M.hill], [1.5, 6.2, 6, M.hill2], [8, 3.6, 4.2, M.hill]].forEach(([x, h, r, m], i) => {
    add(new THREE.ConeGeometry(r, h, 5), m, x, h / 2 - .6, -12.5 - i % 2).castShadow = false;
  });

  /* veci, ktoré sa počas dňa objavujú */
  const prop = () => { const g = new THREE.Group(); scene.add(g); return g; };
  const breakfast = prop(), lunch = prop(), sweet = prop();
  function table(g, x, z, umbrella) {
    cyl(.6, .6, .08, 10, M.white, x, .78, z, g);
    cyl(.05, .05, .75, 6, M.edge, x, .4, z, g);
    [-.85, .85].forEach(dx => { box(.4, .08, .4, M.wood, x + dx, .48, z, g); box(.08, .5, .4, M.wood, x + dx * 1.2, .72, z, g); });
    if (umbrella) {
      cyl(.04, .04, 1.6, 6, M.edge, x, 1.5, z, g);
      add(new THREE.ConeGeometry(1.15, .55, 8), M.cake, x, 2.4, z, g);
    }
  }
  table(breakfast, -.2, 2.2, false);
  [-.22, .2].forEach(dx => { cyl(.1, .08, .18, 8, M.car, -.2 + dx, .91, 2.2, breakfast); cyl(.2, .2, .03, 10, M.trim, -.2 + dx, .84, 2.45, breakfast); });
  table(lunch, -.7, -.7, true); table(lunch, .9, 1.2, true); table(lunch, -.9, 3.2, true);
  table(sweet, -.2, 2.2, false);
  cyl(.42, .42, .26, 12, M.cake, -.2, .96, 2.2, sweet);
  cyl(.3, .3, .22, 12, M.white, -.2, 1.2, 2.2, sweet);
  for (let i = 0; i < 6; i++) ball(.07, M.flower, -.2 + Math.cos(i) * .18, 1.36, 2.2 + Math.sin(i) * .18, sweet);

  /* auto s pizzou */
  const car = prop();
  box(2, .55, 1.05, M.car, 0, .62, 0, car);
  box(1.15, .55, 1, M.white, -.2, 1.16, 0, car);
  box(.5, .4, 1.02, M.dark, .2, 1.16, 0, car);
  box(.7, .14, .7, M.cake, -.35, 1.52, 0, car);
  [[-.65, .53], [.65, .53], [-.65, -.53], [.65, -.53]].forEach(([x, z]) => { cyl(.27, .27, .18, 12, M.dark, x, .32, z, car).rotation.x = Math.PI / 2; });
  const headlight = new THREE.PointLight(0xffe2a8, 0, 6); headlight.position.set(1.3, .7, 0); car.add(headlight);

  /* slnko, mesiac, hviezdy, svetlá */
  const hemi = new THREE.HemisphereLight(0xffffff, 0x6b7a55, 1.4); scene.add(hemi);
  const sun = new THREE.DirectionalLight(0xffffff, 2.2);
  sun.castShadow = true;
  sun.shadow.mapSize.set(1024, 1024);
  Object.assign(sun.shadow.camera, { left: -16, right: 16, top: 16, bottom: -16, far: 60 });
  scene.add(sun);
  const orb = add(new THREE.IcosahedronGeometry(.9, 2), new THREE.MeshBasicMaterial({ color: 0xffd36b }));
  orb.castShadow = false;
  const stars = new THREE.Points(
    new THREE.BufferGeometry().setFromPoints(Array.from({ length: 220 }, (_, i) =>
      new THREE.Vector3(Math.sin(i * 12.9898) * 30, 5 + Math.abs(Math.sin(i * 78.233)) * 16, -18 - Math.abs(Math.cos(i * 37.719)) * 6))),
    new THREE.PointsMaterial({ color: 0xffffff, size: .13, transparent: true, opacity: 0 }));
  scene.add(stars);
  const lamps = [[-2.2, 2.5], [-1.5, -1.8], [2.2, 1.2]].map(([x, z]) => { const l = new THREE.PointLight(0xffb955, 0, 7); l.position.set(x, 2.4, z); scene.add(l); return l; });

  /* kľúčové snímky dňa: ráno, obed, popoludnie, podvečer, noc */
  const C = h => new THREE.Color(h);
  const K = [
    { min: 420,  top: C('#ffd9c4'), bot: C('#fff3e6'), sun: C('#ffd2a6'), si: 2.1, hi: 1.4, glow: .35, sunPos: [-13, 7, 4],  cam: -.42, el: .46 },
    { min: 720,  top: C('#bfe0fa'), bot: C('#eef7ff'), sun: C('#ffffff'), si: 2.6, hi: 1.5, glow: 0,   sunPos: [-3, 14, 7],   cam: -.12, el: .54 },
    { min: 900,  top: C('#cfe6f7'), bot: C('#fff8ea'), sun: C('#fff2d6'), si: 2.3, hi: 1.4, glow: 0,   sunPos: [6, 12, 7],    cam: .14,  el: .50 },
    { min: 1110, top: C('#f59a7a'), bot: C('#ffd9a8'), sun: C('#ff9a55'), si: 1.6, hi: .9,  glow: .7,  sunPos: [13, 5, 4],    cam: .42,  el: .42 },
    { min: 1320, top: C('#0d1330'), bot: C('#2a3562'), sun: C('#8fa6ff'), si: .5,  hi: .45, glow: 1.6, sunPos: [8, 11, -6],   cam: .06,  el: .36 },
  ];

  const clock = section.querySelector('[data-clock]');
  const bar = section.querySelector('[data-bar]');
  const steps = [...section.querySelectorAll('[data-step]')];
  const lerp = THREE.MathUtils.lerp;
  const top = new THREE.Color(), bot = new THREE.Color();
  let width = 0, height = 0, dist = 40, goal = 0, now = -1, active = -1, visible = false;

  function resize() {
    width = canvas.clientWidth; height = canvas.clientHeight;
    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    const wide = width >= 900;
    // vzdialenosť tak, aby sa dom zmestil do voľnej časti obrazovky
    const halfW = wide ? 16 : 9.6;
    dist = Math.max(27, halfW / (Math.tan(THREE.MathUtils.degToRad(15)) * camera.aspect));
    camera.setViewOffset(width, height, wide ? -width * .17 : 0, wide ? -height * .07 : height * .15, width, height);
    camera.updateProjectionMatrix();
    now = -1;
  }

  function progress() {
    const r = section.getBoundingClientRect();
    return THREE.MathUtils.clamp(-r.top / (r.height - innerHeight), 0, 1);
  }

  const pop = (g, on) => {
    const s = lerp(g.scale.x, on ? 1 : 0, reduce ? 1 : .14);
    g.scale.setScalar(s); g.visible = s > .02;
    return Math.abs(s - (on ? 1 : 0)) > .005;
  };
  // skupiny rastú zo svojho miesta, nie zo stredu sveta
  [breakfast, lunch, sweet].forEach(g => {
    const c = new THREE.Box3().setFromObject(g).getCenter(new THREE.Vector3()); c.y = 0;
    g.children.forEach(o => o.position.sub(c)); g.position.copy(c); g.scale.setScalar(0);
  });

  function frame() {
    if (!visible) return;
    requestAnimationFrame(frame);
    const p = goal * (K.length - 1);
    now = now < 0 || reduce ? p : lerp(now, p, .08);
    const i = Math.min(Math.floor(now), K.length - 2), f = THREE.MathUtils.smoothstep(now - i, 0, 1);
    const a = K[i], b = K[i + 1], mix = k => lerp(a[k], b[k], f);
    const step = Math.round(now);

    const moving = [pop(breakfast, step === 0), pop(lunch, step === 1), pop(sweet, step === 2)].some(Boolean);

    top.lerpColors(a.top, b.top, f); bot.lerpColors(a.bot, b.bot, f);
    section.style.setProperty('--sky-top', '#' + top.getHexString());
    section.style.setProperty('--sky-bot', '#' + bot.getHexString());
    section.classList.toggle('is-night', now > 3.45);

    sun.color.lerpColors(a.sun, b.sun, f);
    sun.intensity = mix('si'); hemi.intensity = mix('hi');
    sun.position.set(lerp(a.sunPos[0], b.sunPos[0], f), lerp(a.sunPos[1], b.sunPos[1], f), lerp(a.sunPos[2], b.sunPos[2], f));
    orb.position.set(1.5 + now * 2.4, 6.6 + Math.sin(Math.min(now, 3) / 3 * Math.PI) * 2.6 - (now > 3 ? 1 : 0), -13);
    orb.material.color.set(now > 3.5 ? 0xe8edff : 0xffd36b);
    const night = THREE.MathUtils.clamp(now - 3, 0, 1);
    stars.material.opacity = night;
    lamps.forEach(l => l.intensity = night * 9);
    const glow = mix('glow');
    windows.forEach((w, n) => w.emissiveIntensity = glow * (n % 4 === 2 && glow < 1 ? .3 : 1));

    // auto parkuje na dvore, podvečer sa otvorí brána a odíde s pizzou
    const smooth = THREE.MathUtils.smoothstep;
    const way = smooth(now, 2.4, 3.1) - smooth(now, 3.35, 3.85);
    const out = Math.min(way * 2, 1), along = Math.max(way * 2 - 1, 0);
    car.position.set(1.5 + along * 7.5, 0, 4.1 + out * 4.1);
    car.rotation.y = -Math.PI / 2 * (1 - Math.min(along * 3, 1));
    gate.position.x = -5.4 * (smooth(now, 2.1, 2.45) - smooth(now, 3.8, 4));
    headlight.intensity = THREE.MathUtils.clamp(now - 2.3, 0, 1) * 8;

    const az = mix('cam'), el = mix('el');
    camera.position.set(Math.sin(az) * Math.cos(el) * dist, Math.sin(el) * dist + 1.5, Math.cos(az) * Math.cos(el) * dist);
    camera.lookAt(0, 1.8, 0);

    const t = Math.round(mix('min') / 5) * 5;
    clock.textContent = `${Math.floor(t / 60)}:${String(t % 60).padStart(2, '0')}`;
    bar.style.transform = `scaleX(${goal})`;
    if (step !== active) { active = step; steps.forEach((s, n) => s.classList.toggle('is-active', n === step)); }

    renderer.render(scene, camera);
    return moving;
  }

  steps.forEach((s, n) => s.querySelector('button')?.addEventListener('click', () => {
    const y = section.getBoundingClientRect().top + scrollY + (section.offsetHeight - innerHeight) * n / (K.length - 1);
    scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
  }));
  addEventListener('scroll', () => { goal = progress(); }, { passive: true });
  new ResizeObserver(resize).observe(canvas);
  resize(); goal = progress();
  new IntersectionObserver(([e]) => {
    const was = visible; visible = e.isIntersecting;
    if (visible && !was) requestAnimationFrame(frame);
  }, { rootMargin: '200px' }).observe(section);
  section.classList.add('is-ready');
}

if (canvas) start();
