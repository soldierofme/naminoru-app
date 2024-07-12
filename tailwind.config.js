import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
module exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
        require('daisyui'),
    ],

    daisyui: {
        themes: [
          {
            mytheme: {
              "primary": "#3b82f6",
              "secondary": "#6b7280",
              "accent": "#f472b6",
              "neutral": "#1f2937",
              "base-100": "#ffffff",
              "info": "#3abff8",
              "success": "#36d399",
              "warning": "#fbbd23",
              "error": "#f87272",
            },
          },
        ],
        styled: true,
        base: true,
        utils: true,
        logs: true,
        rtl: false,
        prefix: "",
    },
};
