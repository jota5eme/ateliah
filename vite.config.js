import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/kanban.css',
                'resources/js/pages/trabalho-cadastrar.js',
                'resources/js/pages/trabalho-editar.js',
                'resources/js/pages/kanban-drag.js',
                'resources/js/pages/cliente-detalhes.js',
                'resources/js/pages/login.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources'),
        }
    },
});