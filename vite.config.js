import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/base.css',
                'resources/css/components.css',
                'resources/css/layouts/app.css',
                'resources/css/pages/auth.css',
                'resources/css/pages/admin-home.css',
                'resources/css/pages/admin-users.css',
                'resources/css/pages/admin-graduates.css',
                'resources/css/pages/admin-stats.css',
                'resources/js/layouts/app.js',
                'resources/js/pages/login.js',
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
