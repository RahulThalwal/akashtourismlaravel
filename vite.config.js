import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // New design system.
                'resources/css/app.css',
                'resources/js/app.js',
                // Old pages, until each one is rebuilt (removed by the end of Phase 4).
                'resources/css/legacy.css',
                'resources/css/destination-detail.css',
                'resources/js/legacy.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
