import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// CSS staat in public/css/app.css en wordt geladen met asset(), niet via Vite.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
