import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const rootDir = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

const fileCopies = [
    // Unified jQuery (3.7.1) & Bootstrap 4 (4.6.2)
    ['node_modules/jquery/dist/jquery.min.js', 'public/vendor/jquery/jquery.min.js'],
    ['node_modules/bootstrap/dist/css/bootstrap.min.css', 'public/vendor/bootstrap/css/bootstrap.min.css'],
    ['node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', 'public/vendor/bootstrap/js/bootstrap.bundle.min.js'],

    // Bootstrap Icons
    ['node_modules/bootstrap-icons/font/bootstrap-icons.css', 'public/vendor/css/bootstrap-icons.css'],

    // SweetAlert2
    ['node_modules/sweetalert2/dist/sweetalert2.all.min.js', 'public/vendor/sweetalert/sweetalert2.all.min.js'],
    ['node_modules/sweetalert2/dist/sweetalert2.min.css', 'public/vendor/sweetalert/sweetalert2.min.css'],

    // Quill + plugins
    ['node_modules/quill/dist/quill.min.js', 'public/vendor/quill/quill.min.js'],
    ['node_modules/quill/dist/quill.snow.css', 'public/vendor/quill/quill.snow.css'],
    ['node_modules/quill-emoji/dist/quill-emoji.js', 'public/vendor/quill/quill-emoji.js'],
    ['node_modules/quill-emoji/dist/quill-emoji.css', 'public/vendor/quill/quill-emoji.css'],
    ['node_modules/quill-mention/dist/quill.mention.min.js', 'public/vendor/quill/quill.mention.min.js'],
    ['node_modules/quill-mention/dist/quill.mention.min.css', 'public/vendor/quill/quill.mention.min.css'],
    ['node_modules/quill-magic-url/dist/index.js', 'public/vendor/quill/quill-magic-url.js'],

    // CropperJS
    ['node_modules/cropperjs/dist/cropper.min.js', 'public/vendor/cropper/cropper.min.js'],
    ['node_modules/cropperjs/dist/cropper.min.css', 'public/vendor/cropper/cropper.min.css'],

    // Pickr
    ['node_modules/@simonwep/pickr/dist/pickr.min.js', 'public/vendor/pickr/pickr.min.js'],
    ['node_modules/@simonwep/pickr/dist/themes/classic.min.css', 'public/vendor/pickr/themes/classic.min.css'],

    // Dropify & Bootstrap-Select
    ['node_modules/dropify/dist/js/dropify.min.js', 'public/vendor/dropify/js/dropify.min.js'],
    ['node_modules/dropify/dist/css/dropify.min.css', 'public/vendor/dropify/css/dropify.min.css'],
    ['node_modules/bootstrap-select/dist/js/bootstrap-select.min.js', 'public/vendor/bootstrap-select/js/bootstrap-select.min.js'],
    ['node_modules/bootstrap-select/dist/css/bootstrap-select.min.css', 'public/vendor/bootstrap-select/css/bootstrap-select.min.css'],

    // Moment Timezone & Signature Pad
    ['node_modules/moment-timezone/builds/moment-timezone-with-data-10-year-range.js', 'public/vendor/moment/moment-timezone-with-data-10-year-range.js'],
    ['node_modules/signature_pad/dist/signature_pad.umd.min.js', 'public/vendor/jquery/signature_pad.min.js'],
];

const dirCopies = [
    ['node_modules/bootstrap-icons/font/fonts', 'public/vendor/css/fonts'],
    ['node_modules/dropify/dist/fonts', 'public/vendor/dropify/fonts'],
];

let copied = 0;

for (const [srcRel, destRel] of fileCopies) {
    const src = path.resolve(rootDir, srcRel);
    const dest = path.resolve(rootDir, destRel);
    if (!fs.existsSync(src)) {
        console.warn(`[sync-vendor] Missing source: ${srcRel}`);
        continue;
    }
    fs.mkdirSync(path.dirname(dest), { recursive: true });
    fs.copyFileSync(src, dest);
    copied++;
}

for (const [srcRel, destRel] of dirCopies) {
    const src = path.resolve(rootDir, srcRel);
    const dest = path.resolve(rootDir, destRel);
    if (!fs.existsSync(src)) {
        continue;
    }
    fs.mkdirSync(dest, { recursive: true });
    fs.cpSync(src, dest, { recursive: true, force: true });
}

console.log(`[sync-vendor] Synced ${copied} unified vendor assets from node_modules -> public/vendor/.`);
