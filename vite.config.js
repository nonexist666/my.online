import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Archivo Black', {
                    weights: [400],
                }),
                bunny('Pixelify Sans', {
                    weights: [400, 500, 600, 700],
                }),
                bunny('Space Grotesk', {
                    weights: [400, 500, 700],
                }),
                bunny('Playfair Display', {
                    weights: [400, 500, 700],
                    styles: ['normal', 'italic'],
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
});
