import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/client.css',
                'resources/css/aos.css',
                'resources/js/aos.js',
                'resources/css/fullcalendar.css',
                'resources/js/carousel.js',
                'resources/js/alpine.js',
                'resources/js/fullcalendar.js',
            ],
            buildDirectory: 'build',
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        manifest: true,
        outDir: 'public/build',
        manifestDir: '.', // 👈 This puts manifest.json directly in build/
        rollupOptions: {
            output: {
                entryFileNames: `[name].js`,
                chunkFileNames: `[name].js`,
                assetFileNames: `[name].[ext]`,
            }
        }
    },
    server: {
        cors: true,
    },
});
