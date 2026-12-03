import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

// Build ra dist/ + manifest; theme đọc dist/.vite/manifest.json để enqueue (inc/assets.php).
export default defineConfig({
  base: './',
  plugins: [tailwindcss()],
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: { main: 'src/js/main.js', login: 'src/css/login.css' },
    },
  },
});
