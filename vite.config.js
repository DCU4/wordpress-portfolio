import { defineConfig } from 'vite';

export default defineConfig({
  root: 'src',
  css: {
    preprocessorOptions: {
      scss: {
        api: 'modern-compiler',
      },
    },
  },
  build: {
    outDir: '../dist',
    rollupOptions: {
      output: {
        entryFileNames: 'js/[name].js',
        assetFileNames: 'css/[name].css'
      },
    }
  },
});