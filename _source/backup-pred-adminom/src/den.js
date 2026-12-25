/* Prehliadka penziónu – 3D model podľa fotiek, kamera letí sama ako dron */
import * as THREE from 'three';
import { EffectComposer } from 'three/examples/jsm/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/examples/jsm/postprocessing/RenderPass.js';
import { GTAOPass } from 'three/examples/jsm/postprocessing/GTAOPass.js';
import { OutputPass } from 'three/examples/jsm/postprocessing/OutputPass.js';

const box3d = document.querySelector('[data-tour]');
const canvas = box3d?.querySelector('canvas');

function start() {
  let renderer;
  try { renderer = new THREE.WebGLRenderer({ canvas, antialias: true }); }
  catch (e) { box3d.closest('section').hidden = true; return; }

  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const small = matchMedia('(max-width: 899px)').matches;
  renderer.setPixelRatio(Math.min(devicePixelRatio, small ? 1.5 : 1.75));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = .92;

  const scene = new THREE.Scene();
  scene.fog = new THREE.Fog(0xc3ced8, 42, 150);
  const camera = new THREE.PerspectiveCamera(36, 16 / 9, .5, 400);

  /* ---------- textúry kreslené do canvasu ---------- */
  let seed = 7;
  const rnd = (a = 0, b = 1) => a + (b - a) * ((seed = (seed * 16807) % 2147483647) / 2147483647);
  const grey = v => `rgb(${v | 0},${v | 0},${v | 0})`;
  function texture(size, draw, units) {
    const c = document.createElement('canvas'); c.width = c.height = size;
    draw(c.getContext('2d'), size);
    const t = new THREE.CanvasTexture(c);
    t.colorSpace = THREE.SRGBColorSpace;
    t.anisotropy = renderer.capabilities.getMaxAnisotropy();
    if (units) { t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(1 / units, 1 / units); }
    return t;
  }
  function speckle(g, s, base, spread, n, r = 1.5) {
    g.fillStyle = grey(base); g.fillRect(0, 0, s, s);
    for (let i = 0; i < n; i++) { g.fillStyle = grey(base + rnd(-spread, spread)); g.beginPath(); g.arc(rnd(0, s), rnd(0, s), rnd(.4, r), 0, 7); g.fill(); }
  }
  const stucco = texture(512, (g, s) => speckle(g, s, 232, 22, 26000, 1.6), 1.6);
  const asphalt = texture(512, (g, s) => speckle(g, s, 190, 55, 22000, 2), 3);
  const shingle = texture(512, (g, s) => {
    for (let row = 0; row < 16; row++) {
      const off = (row % 2) * 24 + rnd(-6, 6);
      for (let x = -64; x < s + 64; x += 48) {
        g.fillStyle = grey(rnd(150, 245)); g.fillRect(x + off, row * 32, 47, 32);
        g.fillStyle = grey(95); g.fillRect(x + off, row * 32, 2, 32);
      }
      g.fillStyle = 'rgba(0,0,0,.55)'; g.fillRect(0, row * 32 + 27, s, 5);
    }
    for (let i = 0; i < 9000; i++) { g.fillStyle = `rgba(255,255,255,${rnd(0, .25)})`; g.fillRect(rnd(0, s), rnd(0, s), 2, 2); }
  }, 2);
  const hex = texture(512, (g, s) => {
    g.fillStyle = grey(120); g.fillRect(0, 0, s, s);
    const w = 64, h = s / 10;
    for (let row = -1; row < 11; row++) for (let col = -1; col < 9; col++) {
      const x = col * w + (((row % 2) + 2) % 2) * w / 2, y = row * h;
      // rovnaký odtieň na protiľahlých okrajoch, aby dlažba nadväzovala
      seed = ((row + 10) % 10) * 971 + ((col + 8) % 8) * 137 + 5;
      rnd();
      g.fillStyle = grey(rnd(190, 240));
      g.beginPath();
      for (let k = 0; k < 6; k++) { const a = Math.PI / 6 + k * Math.PI / 3; g.lineTo(x + Math.cos(a) * 35, y + Math.sin(a) * 34); }
      g.fill(); g.strokeStyle = grey(125); g.lineWidth = 3; g.stroke();
    }
    for (let i = 0; i < 7000; i++) { g.fillStyle = `rgba(0,0,0,${rnd(0, .14)})`; g.fillRect(rnd(0, s), rnd(0, s), 2, 2); }
  }, 1.9);
  const grain = texture(256, (g, s) => {
    g.fillStyle = grey(225); g.fillRect(0, 0, s, s);
    for (let i = 0; i < 500; i++) { g.fillStyle = `rgba(${rnd() > .5 ? '255,255,255' : '60,40,20'},${rnd(.05, .3)})`; g.fillRect(rnd(0, s), rnd(-40, s), rnd(1, 3), rnd(30, 140)); }
  }, 1);
  const rock = texture(256, (g, s) => {
    speckle(g, s, 215, 45, 7000, 3);
    g.fillStyle = grey(120);
    for (let row = 0; row < 4; row++) { g.fillRect(0, row * 64, s, 4); g.fillRect((row % 2) * 64 + 30, row * 64, 4, 64); g.fillRect((row % 2) * 64 + 158, row * 64, 4, 64); }
  }, 1);
  const grass = texture(512, (g, s) => {
    g.fillStyle = '#69803f'; g.fillRect(0, 0, s, s);
    for (let i = 0; i < 26000; i++) { g.strokeStyle = `hsl(${rnd(70, 105)},${rnd(25, 48)}%,${rnd(20, 46)}%)`; const x = rnd(0, s), y = rnd(0, s); g.beginPath(); g.moveTo(x, y); g.lineTo(x + rnd(-3, 3), y - rnd(3, 9)); g.stroke(); }
  }, 6);
  const needles = texture(256, (g, s) => {
    g.lineCap = 'round';
    for (let i = 0; i < 620; i++) {
      const t = rnd(), x = t * s * .95, reach = (1 - t * .75) * s * .4, a = rnd(-1, 1);
      g.strokeStyle = `hsl(${rnd(105, 140)},${rnd(25, 45)}%,${rnd(14, 34)}%)`; g.lineWidth = rnd(2, 4);
      g.beginPath(); g.moveTo(x, s / 2); g.lineTo(x + rnd(8, 34), s / 2 + a * reach); g.stroke();
    }
  });
  const leaves = texture(256, (g, s) => {
    for (let i = 0; i < 260; i++) {
      const a = rnd(0, 7), r = Math.sqrt(rnd()) * s * .42;
      g.fillStyle = `hsl(${rnd(80, 125)},${rnd(30, 52)}%,${rnd(18, 45)}%)`;
      g.beginPath(); g.ellipse(s / 2 + Math.cos(a) * r, s / 2 + Math.sin(a) * r, rnd(9, 16), rnd(5, 9), rnd(0, 3), 0, 7); g.fill();
    }
  });

  /* ---------- materiály ---------- */
  const mat = (color, map, extra) => new THREE.MeshStandardMaterial({ color, map, roughness: .92, ...extra });
  const bumpy = (color, map, k, extra) => mat(color, map, { bumpMap: map, bumpScale: k, ...extra });
  const M = {
    wall: bumpy(0xe6c795, stucco, .6), trim: bumpy(0xf3dfb8, stucco, .4), plinth: bumpy(0x8f6a56, stucco, 2),
    roof: bumpy(0x50545d, shingle, 2.5, { roughness: .8 }), edge: mat(0x2b2c30, null, { roughness: .6 }),
    wood: mat(0xb7782a, grain, { roughness: .55 }), door: mat(0xc98a2c, grain, { roughness: .5 }), fascia: mat(0x6e3f24, grain, { roughness: .7 }),
    paving: bumpy(0xc4bbae, hex, 1.5), brick: bumpy(0xb4826e, hex, 1.5), road: mat(0x777674, asphalt), ground: mat(0xffffff, grass),
    slat: mat(0xa99069, grain, { roughness: .8 }), stone: bumpy(0xd2cfc7, rock, 3), metal: mat(0x4a3b33, null, { roughness: .45, metalness: .6 }),
    dark: mat(0x1f2024), bin: mat(0x2c6b40, null, { roughness: .5 }), beacon: mat(0xf08a1c, null, { roughness: .3 }),
    pot: mat(0xa85c38, stucco), trunk: mat(0x5a4130, grain),
    glass: new THREE.MeshStandardMaterial({ color: 0x8d9ba6, roughness: .04, metalness: .92, envMapIntensity: 1.3 }),
  };

  function add(geo, m, x = 0, y = 0, z = 0, parent = scene) {
    const o = new THREE.Mesh(geo, m);
    o.position.set(x, y, z);
    o.castShadow = o.receiveShadow = true;
    parent.add(o);
    return o;
  }
  const box = (w, h, d, m, x, y, z, p) => add(new THREE.BoxGeometry(w, h, d), m, x, y, z, p);
  const cyl = (rt, rb, h, s, m, x, y, z, p) => add(new THREE.CylinderGeometry(rt, rb, h, s), m, x, y, z, p);
  const group = (x = 0, y = 0, z = 0, ry = 0, parent = scene) => {
    const g = new THREE.Group(); g.position.set(x, y, z); g.rotation.y = ry; parent.add(g); return g;
  };
  // mnohouholník v rovine XY vytiahnutý od z0 po z1
  function solid(pts, z0, z1, m, p) {
    const shape = new THREE.Shape(pts.map(([x, y]) => new THREE.Vector2(x, y)));
    return add(new THREE.ExtrudeGeometry(shape, { depth: z1 - z0, bevelEnabled: false }), m, 0, 0, z0, p);
  }
  const slab = (a, b, t, z0, z1, m, p) => solid([a, b, [b[0], b[1] + t], [a[0], a[1] + t]], z0, z1, m, p);

  /* ---------- terén a ulica ---------- */
  add(new THREE.CircleGeometry(190, 48), M.ground).rotation.x = -Math.PI / 2;
  box(16, .08, 9, M.paving, 0, .02, 1.9);
  box(60, .08, 1.3, M.paving, 0, .03, 7.45);
  box(60, .06, 4.2, M.road, 0, .03, 10.3);
  box(60, .09, .22, M.stone, 0, .05, 8.15);
  [[-2.55, 1.3, .35, 7.4], [2.55, .8, .35, 6.6], [0, -2.18, 5.4, .35], [0, 6.15, 16, .3]].forEach(([x, z, w, d]) => box(w, .03, d, M.brick, x, .07, z));

  /* ---------- dom v tvare U ---------- */
  const house = group();
  // krídlo so štítom: xo = vonkajšia stena, xi = stena do dvora, r = hrebeň
  function wing(s, zFront) {
    const xo = s * 7.5, xi = s * 2.9, r = s * 6;
    const eo = 4, ei = 2.9, top = 6.5, z0 = -7;
    solid([[xo, 0], [xi, 0], [xi, ei], [r, top], [xo, eo]], z0, zFront, M.wall, house);
    const lowO = [xo + s * .3, eo - .5], lowI = [xi - s * .35, ei - .25];
    slab(lowO, [r, top], .13, z0 - .25, zFront + .3, M.roof, house);
    slab([r, top], lowI, .13, z0 - .25, zFront + .3, M.roof, house);
    slab([lowO[0], lowO[1] - .22], [r, top - .22], .22, zFront, zFront + .24, M.fascia, house);
    slab([r, top - .22], [lowI[0], lowI[1] - .22], .22, zFront, zFront + .24, M.fascia, house);
    solid([[xi, 1.9], [xi, ei], [xi + s * 1.05, ei + .02]], zFront, zFront + .04, M.fascia, house);
    box(.2, .14, zFront - z0 + .55, M.edge, r, top + .12, (zFront + z0) / 2, house);
    box(4.66, .5, zFront - z0 + .06, M.plinth, s * 5.2, .25, (zFront + z0) / 2, house);
    // žľab a zvod
    cyl(.09, .09, zFront + 2.8, 8, M.metal, lowI[0], lowI[1] - .02, (zFront - 2.2) / 2, house).rotation.x = Math.PI / 2;
    cyl(.07, .07, 2.6, 8, M.metal, xi + s * .12, 1.32, zFront + .1, house);
    for (let z = zFront - .2; z > -2.4; z -= .55) box(.05, .12, .05, M.edge, s * 3.3, 3.5, z, house);
  }
  wing(-1, 5);
  wing(1, 4);
  const back = group(0, 0, 0, -Math.PI / 2, house);
  solid([[-7, 0], [-2.5, 0], [-2.5, 2.9], [-4.8, 6.2], [-7, 3.8]], -6, 6, M.wall, back);
  slab([-7.3, 3.4], [-4.8, 6.2], .13, -6, 6, M.roof, back);
  slab([-4.8, 6.2], [-2.15, 2.65], .13, -6, 6, M.roof, back);
  box(5.9, .5, .1, M.plinth, 0, .25, -2.47, house);
  box(5.4, .14, .14, M.metal, 0, 2.66, -2.12, house);

  function windowOn(p, x, y, w = .8, h = 1) {
    box(w + .3, h + .3, .05, M.trim, x, y, .02, p);
    box(w + .1, h + .1, .06, M.wood, x, y, .045, p);
    box(w - .1, h - .1, .04, M.glass, x, y, .07, p);
    [-1, 1].forEach(k => {
      box(.07, h + .1, .06, M.wood, x + k * (w / 2 + .015), y, .1, p);
      box(w + .1, .07, .06, M.wood, x, y + k * (h / 2 + .015), .1, p);
    });
    box(.05, h, .03, M.wood, x, y, .1, p);
    box(w + .24, .05, .16, M.metal, x, y - h / 2 - .1, .09, p);
  }
  function doorOn(p, x, ch) {
    box(1.08, 2.18, .05, M.trim, x, 1.09, .02, p);
    box(.84, 1.98, .07, M.door, x, 1, .05, p);
    box(.52, .82, .03, M.glass, x, 1.45, .1, p);
    [-.16, 0, .16].forEach(dx => box(.1, .66, .02, M.wood, x + dx, .52, .095, p));
    box(.14, .03, .06, M.metal, x + .28, 1.02, .12, p);
    box(.13, .22, .12, M.edge, x, 2.36, .08, p);
    box(.8, .04, .4, M.dark, x, .09, .3, p);
    if (!ch) return;
    const t = texture(64, c => { c.fillStyle = '#eee'; c.font = '600 44px sans-serif'; c.textAlign = 'center'; c.textBaseline = 'middle'; c.fillText(ch, 32, 36); });
    add(new THREE.PlaneGeometry(.22, .22), mat(0xffffff, t, { transparent: true }), x, 1.62, .122, p).castShadow = false;
  }
  /* muškáty a kríky: veľa malých lístkov a kvetov naraz */
  const blooms = [], foliage = [];
  function cluster(p, x, y, z, rx, ry, rz, nLeaf, nFlower, size = 1) {
    p.updateWorldMatrix(true, false);
    const at = () => p.localToWorld(new THREE.Vector3(x + rnd(-rx, rx), y + rnd(-ry, ry), z + rnd(-rz, rz)));
    for (let i = 0; i < nLeaf; i++) foliage.push([at(), rnd(.16, .26) * size]);
    for (let i = 0; i < nFlower; i++) { const v = at(); v.y += ry * .7; blooms.push([v, rnd(.025, .05)]); }
  }
  function flowerBox(p, x) {
    box(1.05, .16, .24, M.edge, x, .9, .16, p);
    cluster(p, x, 1.06, .19, .48, .08, .1, 30, 34);
  }
  function pot(p, x) {
    cyl(.2, .13, .34, 14, M.pot, x, .23, .36, p);
    cluster(p, x, .52, .36, .16, .1, .14, 16, 22);
  }

  const left = group(-2.9, 0, 0, Math.PI / 2);
  [-3.9, -1.2, 1.4].forEach(x => { windowOn(left, x, 1.62); flowerBox(left, x); });
  doorOn(left, -2.5, 'A'); doorOn(left, .1, 'B');
  [-3.2, -.55, 1].forEach(x => pot(left, x));
  const right = group(2.9, 0, 0, -Math.PI / 2);
  [.2, 2.4].forEach(x => { windowOn(right, x, 1.62); flowerBox(right, x); });
  doorOn(right, -1.2); pot(right, -.4); pot(right, 3.3);
  box(.5, .05, .5, M.metal, 1.3, .5, .55, right); box(.5, .45, .04, M.metal, 1.3, .82, .32, right);
  [[-.22, .34], [.22, .34], [-.22, .76], [.22, .76]].forEach(([dx, dz]) => cyl(.02, .02, .45, 6, M.metal, 1.3 + dx, .28, dz, right));
  const rear = group(0, 0, -2.5);
  doorOn(rear, -1.5, 'C'); windowOn(rear, .7, 1.65, 1.05, .9);
  [.3, .41].forEach(z => box(1.3, .05, .09, M.fascia, .7, .5, z, rear));
  [.68, .8, .92].forEach(y => box(1.3, .08, .04, M.fascia, .7, y, .14, rear));
  [-.6, .6].forEach(dx => { box(.06, .5, .42, M.metal, .7 + dx, .28, .32, rear); box(.06, .5, .05, M.metal, .7 + dx, .74, .11, rear); });
  cyl(.2, .18, .65, 16, M.bin, 2.15, .4, .35, rear);

  // vikier so skosenými bokmi a drevenou lemovkou
  function dormer(x, z, ry, k) {
    const d = group(x, 3.14, z, ry, house); d.scale.setScalar(k);
    solid([[-1.02, 0], [-.52, 1.3], [0, 1.68], [.52, 1.3], [1.02, 0]], -2, -.06, M.roof, d);
    solid([[-.95, 0], [-.48, 1.27], [.48, 1.27], [.95, 0]], -.1, .02, M.fascia, d);
    solid([[-.78, .03], [-.39, 1.12], [.39, 1.12], [.78, .03]], -.05, .05, M.wall, d);
    windowOn(group(0, 0, .04, 0, d), 0, .55, .55, .7);
  }
  [3.5, 1, -1.5].forEach(z => dormer(-2.98, z, Math.PI / 2, 1.16));
  [2.2, -.6].forEach(z => dormer(2.98, z, -Math.PI / 2, 1.16));
  dormer(0, -2.6, 0, 1.2);

  const gableL = group(0, 0, 5);
  windowOn(gableL, -5.6, 3.7, .75, .95);
  const gableR = group(0, 0, 4);
  windowOn(gableR, 5.9, 3.6, .9, .95); windowOn(gableR, 5.9, 1.5, .9, 1.15);
  const sign = texture(512, c => {
    c.scale(512 / 360, 512 / 310);
    c.fillStyle = '#bd8a5c'; c.fillRect(0, 0, 360, 310);
    c.fillStyle = c.strokeStyle = '#fff'; c.textAlign = 'center';
    c.font = '700 54px Georgia, serif'; c.fillText('Penzión', 180, 62);
    c.lineWidth = 6; c.beginPath(); c.roundRect(50, 90, 260, 150, 30); c.stroke();
    c.font = '30px sans-serif'; c.fillText('★★★', 236, 128);
    c.font = 'italic 700 110px Georgia, serif'; c.fillText('Eso', 180, 218);
    c.font = '26px sans-serif'; c.fillText('ubytovanie · pizza', 180, 285);
  });
  add(new THREE.PlaneGeometry(1.8, 1.55), mat(0xffffff, sign), 4.05, 2.55, .03, gableR);
  const sideL = group(-7.5, 0, 0, -Math.PI / 2), sideR = group(7.5, 0, 0, Math.PI / 2);
  [-4, 0, 3].forEach(x => windowOn(sideL, x, 1.6));
  [-2.4, .8, 4.4].forEach(x => windowOn(sideR, x, 1.6));

  /* ---------- plot a brána ---------- */
  const Z = 6.6;
  function pillar(x) { box(.44, 1.35, .44, M.stone, x, .68, Z); box(.56, .1, .56, M.stone, x, 1.4, Z); }
  function slats(from, to, y0, h, z) {
    for (let x = from; x <= to; x += .2) box(.15, h, .045, M.slat, x, y0 + h / 2, z);
    box(to - from + .2, .07, .08, M.metal, (from + to) / 2, y0 + h + .03, z);
  }
  [-7.8, -5.4, -3.1, 3.3, 5.7, 7.8].forEach(pillar);
  [[-7.45, -5.75], [-5.05, -3.45], [3.65, 5.35], [6.05, 7.45]].forEach(([a, b]) => { box(b - a + .26, .45, .26, M.stone, (a + b) / 2, .28, Z); slats(a, b, .5, .72, Z); });
  slats(-2.8, 3, .14, 1.04, Z - .05);
  add(new THREE.SphereGeometry(.12, 16, 12), M.beacon, 3.3, 1.56, Z);

  /* ---------- zeleň ---------- */
  const leafMat = map => new THREE.MeshStandardMaterial({ map, alphaTest: .45, side: THREE.DoubleSide, roughness: 1 });
  const soft = [];  // lístie s dierami, ktoré sa nepočíta do tieňovania kútov
  const dummy = new THREE.Object3D(), tint = new THREE.Color();
  function instances(geo, m, list, place, shadow = true) {
    const mesh = new THREE.InstancedMesh(geo, m, list.length);
    list.forEach((item, i) => {
      dummy.position.set(0, 0, 0); dummy.rotation.set(0, 0, 0); dummy.scale.set(1, 1, 1);
      place(item); dummy.updateMatrix(); mesh.setMatrixAt(i, dummy.matrix);
      const v = rnd(.75, 1.15); mesh.setColorAt(i, tint.setRGB(v, v, v * rnd(.85, 1)));
    });
    mesh.castShadow = mesh.receiveShadow = shadow;
    scene.add(mesh);
    return mesh;
  }
  // vetva smreka: dve prekrížené plochy
  const flat = new THREE.PlaneGeometry(1, .8).translate(.5, 0, 0);
  const branches = [];
  [[-10, -3, 1.3], [-9.8, -6.5, 1.05], [-11.5, 1, .9], [10, -5, 1.25], [9.9, 2.4, 1.1], [8.8, -8.5, 1.15], [-2.6, -10, 1.6], [.4, -10.4, 1.2], [-13, 4.5, .8], [13.5, -1, .9], [-15, -8, 1.3], [15, -9, 1.2]].forEach(([x, z, s]) => {
    cyl(.05 * s, .2 * s, 4.8 * s, 8, M.trunk, x, 2.4 * s, z);
    for (let i = 0; i < 150; i++) {
      const t = i / 150;
      branches.push({ x, y: (.5 + t * 4.3) * s, z, yaw: i * 2.4 + rnd(-.3, .3), droop: -.45 + t * .7 + rnd(-.15, .15), len: ((1 - t) * 1.6 + .3) * s * rnd(.8, 1.15) });
    }
  });
  [-Math.PI / 2, -Math.PI / 6].forEach(tilt => soft.push(instances(flat.clone().rotateX(tilt), leafMat(needles), branches, b => {
    dummy.position.set(b.x, b.y, b.z); dummy.rotation.set(0, b.yaw, b.droop, 'YZX'); dummy.scale.setScalar(b.len);
  })));
  [[-9.4, 3.4], [-9.9, 2.2], [-9, 2.6], [-9.6, 4.6], [9.2, 5.4], [-12, 6.2], [12.4, 4]].forEach(([x, z]) => cluster(scene, x, .65, z, .6, .45, .6, 110, 0, 2));
  soft.push(instances(new THREE.PlaneGeometry(1.5, 1.5), leafMat(leaves), foliage, ([v, s]) => {
    dummy.position.copy(v); dummy.rotation.set(rnd(-1.2, .2), rnd(0, 7), rnd(-.5, .5)); dummy.scale.setScalar(s);
  }));
  instances(new THREE.IcosahedronGeometry(1, 0), mat(0xc22f4c, null, { roughness: .65 }), blooms, ([v, r]) => { dummy.position.copy(v); dummy.scale.setScalar(r); });

  /* les na kopcoch v pozadí */
  const hillY = (a, r) => Math.max(0, (r - 48) / 40) * (11 + 5 * Math.sin(a * 3) + 3 * Math.sin(a * 7 + 2));
  const hillGeo = new THREE.RingGeometry(48, 110, 160, 14);
  const hp = hillGeo.attributes.position;
  for (let i = 0; i < hp.count; i++) {
    const x = hp.getX(i), y = hp.getY(i);
    hp.setXYZ(i, x, hillY(Math.atan2(y, x), Math.min(Math.hypot(x, y), 92)), -y);
  }
  hillGeo.computeVertexNormals();
  add(hillGeo, mat(0x3f5a37, null, { side: THREE.DoubleSide })).castShadow = false;
  const forest = Array.from({ length: 2600 }, () => ({ a: rnd(0, Math.PI * 2), r: rnd(50, 96), s: rnd(.7, 1.7) }));
  instances(new THREE.ConeGeometry(.9, 2.8, 6).translate(0, 1.2, 0), mat(0x35502f), forest, t => {
    dummy.position.set(Math.cos(t.a) * t.r, hillY(t.a, Math.min(t.r, 92)), -Math.sin(t.a) * t.r); dummy.scale.setScalar(t.s);
  }, false);

  /* ---------- textúry v reálnej mierke: UV podľa polohy vo svete ---------- */
  scene.updateMatrixWorld(true);
  const tiled = new Set([stucco, asphalt, shingle, hex, grain, rock, grass]);
  const n = new THREE.Vector3(), t = new THREE.Vector3(), bt = new THREE.Vector3(), up = new THREE.Vector3(0, 1, 0);
  const a = new THREE.Vector3(), b = new THREE.Vector3(), c = new THREE.Vector3(), v = new THREE.Vector3();
  scene.traverse(o => {
    if (!o.isMesh || o.isInstancedMesh || !tiled.has(o.material.map)) return;
    const geo = o.geometry.index ? o.geometry.toNonIndexed() : o.geometry.clone();
    const pos = geo.attributes.position, uv = new Float32Array(pos.count * 2);
    for (let i = 0; i < pos.count; i += 3) {
      const tri = [a, b, c].map((p, k) => p.fromBufferAttribute(pos, i + k).applyMatrix4(o.matrixWorld));
      n.subVectors(b, a).cross(v.subVectors(c, a)).normalize();
      t.crossVectors(up, n);
      if (t.lengthSq() < 1e-4) t.set(1, 0, 0);
      t.normalize(); bt.crossVectors(n, t);
      tri.forEach((p, k) => { uv[(i + k) * 2] = p.dot(t); uv[(i + k) * 2 + 1] = p.dot(bt); });
    }
    geo.setAttribute('uv', new THREE.BufferAttribute(uv, 2));
    o.geometry = geo;
  });

  /* ---------- obloha s mrakmi a svetlo ---------- */
  const sky = new THREE.Mesh(new THREE.SphereGeometry(200, 32, 16), new THREE.ShaderMaterial({
    side: THREE.BackSide, depthWrite: false, fog: false,
    vertexShader: 'varying vec3 d; void main(){ d = normalize(position); gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.); }',
    fragmentShader: `varying vec3 d;
      float h(vec2 p){ return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
      float n(vec2 p){ vec2 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f); return mix(mix(h(i), h(i + vec2(1, 0)), f.x), mix(h(i + vec2(0, 1)), h(i + vec2(1, 1)), f.x), f.y); }
      float fbm(vec2 p){ float s = 0., a = .5; for (int i = 0; i < 5; i++) { s += a * n(p); p *= 2.1; a *= .5; } return s; }
      void main(){
        float y = max(d.y, 0.);
        vec3 col = mix(vec3(.55, .65, .75), vec3(.16, .32, .62), pow(y, .55));
        float cl = smoothstep(.42, .8, fbm(d.xz / (y + .22) * 1.6));
        col = mix(col, vec3(.88, .88, .9), cl * smoothstep(0., .12, y));
        gl_FragColor = vec4(col, 1.);
        #include <tonemapping_fragment>
        #include <colorspace_fragment>
      }`,
  }));
  scene.add(sky);
  const pmrem = new THREE.PMREMGenerator(renderer);
  const envScene = new THREE.Scene(); envScene.add(sky.clone());
  scene.environment = pmrem.fromScene(envScene, 0, 1, 300).texture;
  scene.environmentIntensity = .55;

  scene.add(new THREE.HemisphereLight(0xdbe8ff, 0x6d6450, .8));
  const sun = new THREE.DirectionalLight(0xffe2b8, 2.6);
  sun.position.set(-14, 20, 17);
  sun.castShadow = true;
  sun.shadow.mapSize.setScalar(small ? 2048 : 4096);
  Object.assign(sun.shadow.camera, { left: -18, right: 18, top: 18, bottom: -18, far: 70 });
  sun.shadow.bias = -.0003; sun.shadow.normalBias = .03;
  scene.add(sun);
  renderer.shadowMap.autoUpdate = false;  // scéna sa nehýbe, tieň stačí spočítať raz
  renderer.shadowMap.needsUpdate = true;

  /* ---------- tieňovanie kútov (len na väčších obrazovkách) ---------- */
  let composer = null;
  if (!small) {
    const target = new THREE.WebGLRenderTarget(1, 1, { type: THREE.HalfFloatType, samples: 4 });
    composer = new EffectComposer(renderer, target);
    composer.addPass(new RenderPass(scene, camera));
    const ao = new GTAOPass(scene, camera, 1, 1);
    ao.updateGtaoMaterial({ radius: .7, distanceExponent: 1.5, thickness: 1, scale: 1.1, samples: 16 });
    const hide = ao._overrideVisibility.bind(ao), show = ao._restoreVisibility.bind(ao);
    ao._overrideVisibility = () => { hide(); soft.forEach(o => { o.visible = false; }); };
    ao._restoreVisibility = () => { show(); soft.forEach(o => { o.visible = true; }); };
    composer.addPass(ao);
    composer.addPass(new OutputPass());
  }

  /* ---------- let kamery v uzavretej slučke ---------- */
  const curve = pts => new THREE.CatmullRomCurve3(pts.map(p => new THREE.Vector3(...p)), true, 'centripetal');
  const path = curve([[-17, 4.5, 21], [-5, 3, 18], [4, 5, 15.5], [2, 10, 13], [13, 9, 14], [22, 12, 9], [8, 17, 23], [-13, 11, 20]]);
  const look = curve([[-1, 2.2, 0], [0, 2.2, 0], [0, 2, -1], [0, .8, -1], [1, 1.8, 0], [0, 2, 0], [0, 1, 0], [-1, 1.8, 0]]);
  const LOOP = 48;  // sekúnd na jedno kolo
  const eye = new THREE.Vector3(), aim = new THREE.Vector3();
  const bar = box3d.querySelector('[data-bar]');
  const btn = box3d.querySelector('[data-play]');
  let time = 4, last = 0, playing = !reduce, visible = false, zoom = 1, raf = 0;

  function draw() {
    const k = (time / LOOP) % 1;
    path.getPointAt(k, eye); look.getPointAt(k, aim);
    camera.position.copy(eye).sub(aim).multiplyScalar(zoom).add(aim);
    camera.lookAt(aim);
    sky.position.copy(camera.position);
    if (bar) bar.style.transform = `scaleX(${k})`;
    if (composer) composer.render(); else renderer.render(scene, camera);
  }
  function frame(now) {
    raf = 0;
    if (!visible || !playing) return;
    if (last) time += Math.min((now - last) / 1000, .1);
    last = now;
    draw();
    raf = requestAnimationFrame(frame);
  }
  const run = () => { if (visible && playing && !raf) { last = 0; raf = requestAnimationFrame(frame); } };
  function label() {
    if (!btn) return;
    btn.textContent = playing ? 'Pozastaviť' : 'Prehrať';
  }
  btn?.addEventListener('click', () => { playing = !playing; label(); run(); });

  new ResizeObserver(() => {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    renderer.setSize(w, h, false);
    composer?.setPixelRatio(renderer.getPixelRatio());
    composer?.setSize(w, h);
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    zoom = Math.max(1, 1.55 / camera.aspect) ** .8;  // na úzkom displeji kamera cúvne
    draw();
  }).observe(canvas);
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; run(); }).observe(box3d);
  label();
  box3d.classList.add('is-ready');
}

// model sa stavia, až keď sa k nemu návštevník priblíži
if (canvas) {
  const near = new IntersectionObserver(([e]) => {
    if (!e.isIntersecting) return;
    near.disconnect();
    start();
  }, { rootMargin: '600px' });
  near.observe(box3d);
}
