// favicon.ico, ikony a OG obrázky 1200×630 pre jednotlivé stránky:  node build/seo.mjs
import sharp from 'sharp';
import fs from 'fs';

const svg = fs.readFileSync('favicon.svg');
const png = s => sharp(svg, { density: 72 * s / 64 }).resize(s, s).png().toBuffer();
for (const s of [192, 512]) fs.writeFileSync(`icon-${s}.png`, await png(s));
fs.writeFileSync('apple-touch-icon.png', await png(180));

// ICO s vloženým PNG 48×48
const i = await png(48), head = Buffer.alloc(22);
head.writeUInt16LE(1, 2); head.writeUInt16LE(1, 4); head[6] = 48; head[7] = 48;
head.writeUInt16LE(1, 10); head.writeUInt16LE(32, 12); head.writeUInt32LE(i.length, 14); head.writeUInt32LE(22, 18);
fs.writeFileSync('favicon.ico', Buffer.concat([head, i]));

const pages = {
  home: 'budova', ubytovanie: 'izba-3', 'ubytovanie-izba-standard': 'izba-2', 'ubytovanie-izba-deluxe': 'izba-7', restauracia: 'jedlo-obsluha', menu: 'jedlo-steak',
  pizzeria: 'pizza-pec', cukraren: 'torta-cokoladova', 'relax-a-sport': 'okolie-cyklistika', galeria: 'okolie-hrebene', rezervacia: 'izba-4', kontakt: 'budova', kariera: 'jedlo-kuchyna',
  'ubytovanie-sluzobne-cesty': 'izba-3', 'rodinna-dovolenka': 'okolie-turistika', 'oslavy-a-svadby': 'jedlo-oslava', 'cennik-zakuskov': 'torta-malinova', 'caste-otazky': 'budova',
};
const shade = Buffer.from('<svg width="1200" height="630"><defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset=".45" stop-color="#110c08" stop-opacity="0"/><stop offset="1" stop-color="#110c08" stop-opacity=".85"/></linearGradient></defs><rect width="1200" height="630" fill="url(#g)"/><rect y="620" width="1200" height="10" fill="#c98d35"/></svg>');
const logo = await sharp('assets/img/logo-biele.png').resize({ width: 240 }).toBuffer();
const { height } = await sharp(logo).metadata();
fs.mkdirSync('assets/img/og', { recursive: true });
for (const [page, src] of Object.entries(pages)) {
  const file = ['png', 'jpg', 'jpeg'].map(x => `_source/img/${src}.${x}`).find(f => fs.existsSync(f)) ?? `assets/img/${src}-` + JSON.parse(fs.readFileSync('data/images.json'))[src].widths.at(-1) + '.webp';
  await sharp(file).resize(1200, 630, { fit: 'cover' }).composite([{ input: shade }, { input: logo, left: 56, top: 630 - height - 52 }]).jpeg({ quality: 82 }).toFile(`assets/img/og/${page}.jpg`);
}
console.log('SEO obrázky hotové:', Object.keys(pages).length);
