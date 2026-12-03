import { defineConfig } from 'vitest/config';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: false,
        }),
    ],
    test: {
        environment: 'jsdom',
        globals: true,
        setupFiles: ['./resources/js/tests/setup.js'],
        include: ['resources/js/tests/**/*.{test,spec}.{js,ts,vue}'],
        coverage: {
            provider: 'v8',
            reporter: ['text', 'json', 'html'],
            exclude: [
                'node_modules/',
                'resources/js/tests/',
                'resources/js/bootstrap.js',
                'resources/js/app.js',
                '**/*.config.js',
            ],
        },
    },
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});