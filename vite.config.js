import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Bundles legados da migração (páginas do site atual):
                'resources/css/app-landing.css',
                'resources/css/app-bolao.css',
                'resources/js/entry-landing.js',
                'resources/js/entry-bolao.js',
                // Telas de autenticação (login/registro/senha/perfil):
                'resources/css/app-auth.css',
                'resources/js/entry-auth.js',
                // Painel autenticado (/dashboard):
                'resources/css/app-dashboard.css',
                'resources/js/entry-dashboard.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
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
