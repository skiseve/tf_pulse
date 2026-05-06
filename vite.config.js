import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    server: {
        host: '127.0.0.1', // This forces Vite to use 127.0.0.1 instead of [::1] ie. ipv4 intead of ipv6
        hmr: {
            host: '127.0.0.1',
        },
    },
    plugins: [
        vue(), // Initialize Vue
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            'vue': 'vue/dist/vue.esm-bundler.js', // This allows you to use Vue in Blade templates
        },
    },
});
