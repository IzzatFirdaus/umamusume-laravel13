import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            // spa.ts boots the Inertia + Vue shell and is the only JavaScript entry (ADR-0020 §1).
            // The legacy Blade entry went with the Blade shell (B1).
            input: ['resources/css/app.css', 'resources/js/spa.ts'],
            // No `refresh: true`: that pulls in `vite-plugin-full-reload`, which broadcasts a full
            // page reload for server-side edits (routes/**, lang/**, resources/views/**). The Inertia
            // shell keeps HMR without it, and `vite-dev-config.spec.ts` asserts its absence.
        }),
        tailwindcss(),
        vue(),
    ],
    server: {
        host: '127.0.0.1',
        hmr: {
            host: '127.0.0.1',
        },
        watch: {
            // The browser harness and every session-private run write under `.scratch-uma/`, and
            // the dev server must not reload when a scratch SQLite file changes underneath a test.
            ignored: ['**/storage/framework/views/**', '**/.scratch-uma/**', '**/database/*.sqlite*'],
        },
    },
});
