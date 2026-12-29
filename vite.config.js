import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/plugin.css',
                'resources/js/plugin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
