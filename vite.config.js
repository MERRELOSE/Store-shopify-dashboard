import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    // AJOUTE CE BLOC POUR NGROK :
    server: {
        hmr: {
            host: 'localhost', // Laisse localhost ici
        },
    },
});