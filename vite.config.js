import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: undefined,
            },
        },
        manifest: true,
        outDir: 'public/build',
        assetsDir: 'assets',
        emptyOutDir: true,
        sourcemap: false,
    },
    base: './',
});
