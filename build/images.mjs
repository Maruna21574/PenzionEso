// Generuje responzívne WebP z _source/img do assets/img.  Spustenie: npm run img
import sharp from 'sharp';
import fs from 'node:fs';
import path from 'node:path';
const SRC = '_source/img', OUT = 'assets/img';
const WIDTHS = [480, 800, 1200, 1800, 2400];
fs.mkdirSync(OUT, { recursive: true });
const manifest = {};
for (const file of fs.readdirSync(SRC)) {
  const slug = path.parse(file).name;
  if (slug.startsWith('logo-')) {
    const buf = await sharp(path.join(SRC, file)).trim().toBuffer();
    const meta = await sharp(buf).metadata();
    await sharp(buf).resize({ height: 160, withoutEnlargement: true }).png({ compressionLevel: 9 }).toFile(`${OUT}/${slug}.png`);
    await sharp(buf).resize({ height: 160, withoutEnlargement: true }).webp({ quality: 90 }).toFile(`${OUT}/${slug}.webp`);
    manifest[slug] = { w: meta.width, h: meta.height, widths: [] };
    continue;
  }
  const meta = await sharp(path.join(SRC, file)).metadata();
  const ws = WIDTHS.filter(w => w < meta.width);
  if (!ws.length || ws[ws.length - 1] < meta.width && meta.width < 2400) ws.push(meta.width);
  const uniq = [...new Set(ws)].sort((a, b) => a - b);
  // fotky izieb a jedla: jemné presvetlenie tmavších záberov, trochu farby a ostrosti (obsah sa nemení)
  let light = null;
  if (/^(budova|izba|jedlo|pizza|torta|zakusky)/.test(slug)) {
    const { channels } = await sharp(path.join(SRC, file)).stats();
    const mean = channels.slice(0, 3).reduce((a, c) => a + c.mean, 0) / 3;
    light = Math.min(1.15, Math.max(1.02, 132 / mean));
  }
  for (const w of uniq) {
    let pic = sharp(path.join(SRC, file)).rotate().resize({ width: w, withoutEnlargement: true });
    if (light) pic = pic.modulate({ brightness: light, saturation: 1.08 }).sharpen({ sigma: 0.6 });
    await pic.webp({ quality: w >= 1200 ? 82 : 76, effort: 5 }).toFile(`${OUT}/${slug}-${w}.webp`);
  }
  manifest[slug] = { w: meta.width, h: meta.height, widths: uniq };
}
// og obrázok 1200x630
await sharp(path.join(SRC, 'budova.png')).resize(1200, 630, { fit: 'cover', position: 'centre' }).jpeg({ quality: 82 }).toFile(`${OUT}/og-image.jpg`);
fs.writeFileSync('data/images.json', JSON.stringify(manifest, null, 1));
console.log('Hotovo:', Object.keys(manifest).length, 'obrázkov');
