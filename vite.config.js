import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.js',

        // kalau kamu pakai @vite khusus visit-create:
        'resources/js/pages/visit-create.js',
      ],
      refresh: true,
    }),
  ],
});
