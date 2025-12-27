import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/dashboard-modern.css',
                'resources/css/books-modern.css',
                'resources/css/books-clean.css',
                'resources/css/books-form-modern.css',
                'resources/css/borrowings-ultra-modern.css',
                'resources/js/app.js',
                'resources/js/realtime-activity.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
