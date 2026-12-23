import { build } from 'vite';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const rootDir = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

const entries = [
    { entry: 'resources/js/main.js', fileName: 'main.js', name: 'CravevaMain' },
    { entry: 'resources/js/custom.js', fileName: 'custom.js', name: 'CravevaCustom' },
];

for (const item of entries) {
    await build({
        configFile: false,
        root: rootDir,
        publicDir: false,
        logLevel: 'info',
        build: {
            outDir: 'public/js',
            emptyOutDir: false,
            sourcemap: false,
            minify: true,
            lib: {
                entry: path.resolve(rootDir, item.entry),
                name: item.name,
                formats: ['iife'],
                fileName: () => item.fileName,
            },
        },
    });
}
