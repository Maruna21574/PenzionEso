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
    wall: mat(0xf1d3a2), trim: mat(0xfbe7c4), plinth: mat(0x8a5640), roof: mat(0x3b3d45), edge: mat(0x26272d),
    wood: mat(0xc47a1e), door: mat(0xe29a16), paving: mat(0xc9ab97), ground: mat(0x8fae6b), soil: mat(0x6f8a52),
    pine: mat(0x2f6b45), trunk: mat(0x6b4a2f), flower: mat(0xf3e3bd), leaf: mat(0x4d8a3f), pot: mat(0x8a5a30),
    white: mat(0xf7f4ee), red: mat(0x6b4423), dark: mat(0x1f2024), hill: mat(0x6f8f86), hill2: mat(0x93ada5), cake: mat(0xdcab5e),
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

  /* terén */
  cyl(14, 13.2, 1, 48, M.ground, 0, -.5, 0);
  cyl(13.2, 11.5, 1.2, 48, M.soil, 0, -1.6, 0);
  box(15, .08, 6.2, M.paving, 0, .04, 3.8);

  /* dom */
  const house = new THREE.Group(); scene.add(house);
  box(12, 3, 4.6, M.wall, 0, 1.5, -1.4, house);
  box(12.06, .55, 4.66, M.plinth, 0, .28, -1.4, house);
  box(12.3, .14, 4.9, M.edge, 0, 3.05, -1.4, house);
  const roof = prism(5.3, 2.9, 12.4, M.roof, 0, 3.1, -1.4, house); roof.rotation.y = Math.PI / 2;

  function windowAt(x, y, z, w = 1.05, h = 1.2) {
    box(w + .28, h + .28, .08, M.trim, x, y, z, house);
    box(w + .1, h + .1, .1, M.wood, x, y, z + .02, house);
    const g = glass(); windows.push(g);
    box(w - .08, h - .08, .12, g, x, y, z + .04, house);
    box(.05, h, .02, M.wood, x, y, z + .11, house);
    box(w, .05, .02, M.wood, x, y + .12, z + .11, house);
  }
  // vikiere
  [-3.7, 0, 3.7].forEach(x => {
    box(2, 1.5, 1.9, M.wall, x, 3.9, .15, house);
    prism(2.55, 1.35, 2.3, M.roof, x, 4.6, .2, house);
    prism(2, 1.02, .08, M.wall, x, 4.62, 1.34, house);
    windowAt(x, 4.0, 1.12, .8, .9);
  });

  function letter(ch) {
    const c = document.createElement('canvas'); c.width = c.height = 64;
    const g = c.getContext('2d');
    g.fillStyle = '#fff'; g.font = '700 46px sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.fillText(ch, 32, 36);
    const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
    return new THREE.MeshBasicMaterial({ map: t, transparent: true });
  }
  function doorAt(x, ch) {
    box(1.25, 2.25, .08, M.trim, x, 1.12, .93, house);
    box(.98, 2.05, .12, M.door, x, 1.03, .95, house);
    const g = glass(); windows.push(g);
    box(.62, .85, .14, g, x, 1.45, .95, house);
    add(new THREE.PlaneGeometry(.4, .4), letter(ch), x, 1.6, 1.03, house).castShadow = false;
    box(.12, .2, .12, M.edge, x, 2.5, .98, house);
  }
  doorAt(-2.3, 'A'); doorAt(1.9, 'B'); doorAt(5.0, 'C');
  [-4.6, -.2, 3.45].forEach(x => {
    windowAt(x, 1.65, .92);
    box(1.35, .18, .28, M.edge, x, .92, 1.05, house);
    for (let i = 0; i < 9; i++) {
      ball(.13, i % 3 ? M.flower : M.leaf, x - .56 + i * .14, 1.07 + (i % 2) * .08, 1.1, house);
    }
  });
  [-3.4, .85, 4.2].forEach(x => {
    cyl(.24, .17, .4, 7, M.pot, x, .28, 1.35);
    for (let i = 0; i < 7; i++) ball(.15, i % 2 ? M.flower : M.leaf, x + Math.cos(i) * .18, .58 + (i % 3) * .09, 1.35 + Math.sin(i) * .15);
  });

  /* stromy a hory */
  [[-9.5, -3, 1.3], [-8.4, -6, 1], [-10.8, 1, .9], [9.2, -4.5, 1.25], [10.6, -1, .95], [7.8, -7.5, 1.1], [-5, -8.5, 1.2], [3, -9.5, .9], [-11, 4.5, .7], [11, 4, .75]].forEach(([x, z, s]) => {
    const t = new THREE.Group(); t.position.set(x, 0, z); t.scale.setScalar(s); scene.add(t);
    cyl(.18, .22, .9, 6, M.trunk, 0, .45, 0, t);
    [[1.3, 1.8, 1.5], [1.05, 1.5, 2.4], [.75, 1.3, 3.2]].forEach(([r, h, y]) => add(new THREE.ConeGeometry(r, h, 7), M.pine, 0, y, 0, t));
  });
  [[-6, 4.4, 5, M.hill], [1.5, 6.2, 6, M.hill2], [7.5, 3.6, 4.2, M.hill]].forEach(([x, h, r, m], i) => {
    add(new THREE.ConeGeometry(r, h, 5), m, x, h / 2 - .6, -11.5 - i % 2).castShadow = false;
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
  table(breakfast, -3.6, 4.4, false);
  [-.22, .2].forEach(dx => { cyl(.1, .08, .18, 8, M.red, -3.6 + dx, .91, 4.4, breakfast); cyl(.2, .2, .03, 10, M.trim, -3.6 + dx, .84, 4.65, breakfast); });
  table(lunch, -5, 4.2, true); table(lunch, -1.7, 4.9, true); table(lunch, 1.6, 4.3, true);
  table(sweet, -.3, 4.4, false);
  cyl(.42, .42, .26, 12, M.cake, -.3, .96, 4.4, sweet);
  cyl(.3, .3, .22, 12, M.white, -.3, 1.2, 4.4, sweet);
  for (let i = 0; i < 6; i++) ball(.07, M.flower, -.3 + Math.cos(i) * .18, 1.36, 4.4 + Math.sin(i) * .18, sweet);

  /* auto s pizzou */
  const car = prop();
  box(2, .55, 1.05, M.red, 0, .62, 0, car);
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
  const lamps = [-2.3, 1.9, 5].map(x => { const l = new THREE.PointLight(0xffb955, 0, 7); l.position.set(x, 2.4, 1.6); scene.add(l); return l; });

  /* kľúčové snímky dňa: ráno, obed, popoludnie, podvečer, noc */
  const C = h => new THREE.Color(h);
  const K = [
    { min: 420,  top: C('#ffd9c4'), bot: C('#fff3e6'), sun: C('#ffd2a6'), si: 2.1, hi: 1.4, glow: .35, sunPos: [-13, 7, 4],  cam: -.42, el: .30 },
    { min: 720,  top: C('#bfe0fa'), bot: C('#eef7ff'), sun: C('#ffffff'), si: 2.6, hi: 1.5, glow: 0,   sunPos: [-3, 14, 7],   cam: -.12, el: .36 },
    { min: 900,  top: C('#cfe6f7'), bot: C('#fff8ea'), sun: C('#fff2d6'), si: 2.3, hi: 1.4, glow: 0,   sunPos: [6, 12, 7],    cam: .14,  el: .33 },
    { min: 1110, top: C('#f59a7a'), bot: C('#ffd9a8'), sun: C('#ff9a55'), si: 1.6, hi: .9,  glow: .7,  sunPos: [13, 5, 4],    cam: .42,  el: .27 },
    { min: 1320, top: C('#0d1330'), bot: C('#2a3562'), sun: C('#8fa6ff'), si: .5,  hi: .45, glow: 1.6, sunPos: [8, 11, -6],   cam: .06,  el: .22 },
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
    const halfW = wide ? 13.5 : 8.2;
    dist = Math.max(27, halfW / (Math.tan(THREE.MathUtils.degToRad(15)) * camera.aspect));
    camera.setViewOffset(width, height, wide ? -width * .17 : 0, wide ? 0 : height * .2, width, height);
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

    // auto parkuje, podvečer odíde s pizzou
    const drive = THREE.MathUtils.smoothstep(now, 2.35, 3.1), back = THREE.MathUtils.smoothstep(now, 3.45, 4);
    car.position.set(6.2 + drive * 5.2 - back * 5.2, 0, 4.6 + drive * 1.2 - back * 1.2);
    car.rotation.y = -.1 - drive * .2 + back * .2;
    headlight.intensity = THREE.MathUtils.clamp(now - 2.3, 0, 1) * 8;

    const az = mix('cam'), el = mix('el');
    camera.position.set(Math.sin(az) * Math.cos(el) * dist, Math.sin(el) * dist + 1.5, Math.cos(az) * Math.cos(el) * dist);
    camera.lookAt(0, 2, 0);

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
