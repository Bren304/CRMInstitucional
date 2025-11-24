import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    theme: {
        extend: {
            colors: {
                'uts-light': '#ffffff',
                'uts-green': '#c3d730',
                'uts-green-dark': '#b5c820',
            },
            keyframes: {
                fade: {
                '0%': { opacity: '0' },
                '10%': { opacity: '1' },
                '30%': { opacity: '1' },
                '40%': { opacity: '0' },
                '100%': { opacity: '0' },
                },
            },
            animation: {
                fade: 'fade 18s infinite',
            },
            fontFamily: {
                inter: ['Inter', 'sans-serif'],
            },
        },
    },
    plugins: [forms, typography],
};
