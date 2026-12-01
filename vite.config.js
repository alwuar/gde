import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/sitio.js', 'resources/js/panel.js'],
            refresh: true,
        }),
    ],
});
