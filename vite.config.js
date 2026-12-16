import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js','resources/js/Message/handleFailures.js','resources/js/Dashboard/Dash.js', 'resources/js/Message/sendMessage.js', 'resources/js/Message/GetBroadCast.js','resources/js/Message/Chats.js'],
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
