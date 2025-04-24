import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/app.scss',
                'resources/js/app.js',
                'resources/admin/js/app.js',
                'resources/admin/scss/app.scss',

            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '~bootstrap': path.resolve(__dirname, 'node_modules/bootstrap'),
            'jquery': path.resolve(__dirname, 'node_modules/jquery'),
            '~swiper': path.resolve(__dirname, 'node_modules/swiper'),
            'sweetalert2': path.resolve(__dirname, 'node_modules/sweetalert2'),
            'magnificPopup': path.resolve(__dirname, 'node_modules/magnific"-popup'),
            '~@fortawesome': path.resolve(__dirname, 'node_modules/@fortawesome/fontawesome-free'),
        }
    },
});

