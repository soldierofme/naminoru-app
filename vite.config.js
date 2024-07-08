import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.jsx',  // 拡張子を .jsx に変更
                'resources/js/calendar-app.jsx', 
            ],
            refresh: true,
        }),
        react(),  // Reactプラグインを追加（まだ追加されていない場合）
    ],
});