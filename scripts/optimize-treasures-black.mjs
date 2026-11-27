/**
 * Builds the black-background product photos for the product page stage from
 * scripts/treasures-black.manifest.json (the client's Fundo_PRETO studio shoot).
 *   NN.webp    1200 x 1500   stage photo
 *   tNN.webp    240 x 300    thumbnail
 * Photos are only trimmed to the piece and resized onto their own backdrop colour; nothing is retouched.
 * Cut-outs from sildel.pt (transparent background) are placed on black.
 *
 *   npm run images:treasures-black          (all products)
 *   npm run images:treasures-black abyss    (only the products named)
 */
import fs from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';

const root = path.resolve(import.meta.dirname, '..');
const manifest = JSON.parse(fs.readFileSync(path.join(import.meta.dirname, 'treasures-black.manifest.json'), 'utf8'));
const only = process.argv.slice(2);
const skip = new Set(manifest.skip ?? []);

const sizes = {
    photo: { width: 1200, height: 1500, pad: 120, quality: 80 },
    thumb: { width: 240, height: 300, pad: 22, quality: 70 },
};

const isPhoto = (name) => /\.(jpe?g|png|webp|tiff?)$/i.test(name);

/**
 * Cut-outs (transparent corner) and photos already on black from a live-site folder; lifestyle
 * photos on other backgrounds are left out.
 */
async function liveFiles(folder) {
    const dir = path.join(root, 'source-assets/live-site/products', folder);
    const files = fs.readdirSync(dir).filter(isPhoto).sort().map((name) => path.join(dir, name));
    const keep = [];
    for (const file of files) {
        // Small web thumbnails would only blur at stage size.
        const { width = 0, height = 0 } = await sharp(file).metadata();
        if (Math.min(width, height) < 800 && Math.max(width, height) < 1000) continue;

        const { data } = await sharp(file).ensureAlpha().extract({ left: 2, top: 2, width: 4, height: 4 }).resize(1, 1).raw().toBuffer({ resolveWithObject: true });
        if (data[3] < 128 || Math.max(data[0], data[1], data[2]) < 40) keep.push(file);
    }
    return keep;
}

/** Up to `max` files, spread evenly over each folder and interleaved across folders. */
async function pick(entry, max) {
    if (!Array.isArray(entry)) return (await liveFiles(entry.live)).slice(0, max);

    const folders = entry;
    const lists = folders.map((folder) => {
        const dir = path.join(root, manifest.sourceRoot, folder);
        return fs
            .readdirSync(dir)
            .filter((name) => isPhoto(name) && fs.statSync(path.join(dir, name)).isFile() && !skip.has(`${folder}/${name}`))
            .sort()
            .map((name) => path.join(dir, name));
    });
    const per = Math.ceil(max / lists.length);
    const spread = lists.map((files) => {
        if (files.length <= per) return files;
        return Array.from({ length: per }, (_, i) => files[Math.round((i * (files.length - 1)) / Math.max(1, per - 1))]);
    });

    const picked = [];
    for (let i = 0; picked.length < max && spread.some((list) => i < list.length); i++) {
        spread.forEach((list) => {
            if (i < list.length && picked.length < max) picked.push(list[i]);
        });
    }
    return [...new Set(picked)];
}

/** The backdrop colour, read from the photo's top-left corner. */
async function backdrop(buffer) {
    const { data } = await sharp(buffer).extract({ left: 4, top: 4, width: 8, height: 8 }).resize(1, 1).raw().toBuffer({ resolveWithObject: true });
    return { r: data[0], g: data[1], b: data[2], alpha: 1 };
}

async function render(buffer, bg, size, target) {
    const hex = `#${[bg.r, bg.g, bg.b].map((v) => v.toString(16).padStart(2, '0')).join('')}`;
    let trimmed = buffer;
    try {
        trimmed = await sharp(buffer).trim({ background: hex, threshold: 18 }).toBuffer();
    } catch {
        // Nothing to trim: keep the full frame.
    }

    await sharp(trimmed)
        .resize(size.width - size.pad * 2, size.height - size.pad * 2, { fit: 'contain', background: bg })
        .extend({ top: size.pad, bottom: size.pad, left: size.pad, right: size.pad, background: bg })
        .flatten({ background: bg })
        .webp({ quality: size.quality, effort: 6 })
        .toFile(target);
}

for (const [slug, folders] of Object.entries(manifest.products)) {
    if (only.length && !only.includes(slug)) continue;

    const out = path.join(root, manifest.outputRoot, slug);
    fs.rmSync(out, { recursive: true, force: true });
    fs.mkdirSync(out, { recursive: true });

    const files = await pick(folders, manifest.max);

    for (const [index, file] of files.entries()) {
        const n = String(index + 1).padStart(2, '0');
        const buffer = await sharp(file).rotate().flatten({ background: '#000000' }).toBuffer();
        const bg = await backdrop(buffer);
        await render(buffer, bg, sizes.photo, path.join(out, `${n}.webp`));
        await render(buffer, bg, sizes.thumb, path.join(out, `t${n}.webp`));
    }

    console.log(`ok    treasures-black/${slug}  ${files.length} photos`);
}
