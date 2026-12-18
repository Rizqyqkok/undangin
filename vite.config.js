import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // client dashboard / editor (Livewire ships Alpine itself)
                'resources/css/app.css',
                'resources/js/app.js',
                // public invitation page: tiny CSS + Alpine; GSAP is code-split & lazy loaded
                'resources/css/invitation.css',
                'resources/js/invitation.js',
            ],
            refresh: true,
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules/gsap')) return 'gsap';
                },
            },
        },
    },
});
