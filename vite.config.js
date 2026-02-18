// import { defineConfig } from 'vite';
// import laravel from 'laravel-vite-plugin';
// import tailwindcss from '@tailwindcss/vite';

// export default defineConfig({
//     plugins: [
//         laravel({
//             input: ['resources/css/app.css', 'resources/js/app.js'],
//             refresh: true,
//         }),
//         tailwindcss(),
//     ],
// });










import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [
    laravel({
      input: ['C:/Users/PC/Desktop/corso-laravel/react\src/main.jsx','C:/Users/PC/Desktop/corso-laravel/react/src/App.css','C:/Users/PC/Desktop/corso-laravel/react/src/App.jsx'],
      refresh: true,
    }),
    react(),
  ],
});

//'resources/css/app.css', 'resources/js/app.jsx'],