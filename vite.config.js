import { defineConfig } from 'vite-plus';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    fmt: {
        singleQuote: true,
        printWidth: 80,
        ignorePatterns: [
            'CHANGELOG.md',
            'bootstrap/ssr/**',
            'composer.lock',
            'public/build/**',
        ],
        overrides: [
            { files: ['*.yml', '*.yaml'], options: { singleQuote: false } },
        ],
    },
    lint: {
        ignorePatterns: ['bootstrap/ssr/**', 'public/build/**', 'vendor/**'],
        options: {
            typeAware: true,
            typeCheck: true,
        },
    },
    staged: {
        '*.{js,mjs,cjs,ts,css,json,md}': 'vp check --fix',
    },
});
