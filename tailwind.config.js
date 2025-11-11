import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Manrope', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary': {
                    50: '#e6f0f7',
                    100: '#cce0ef',
                    200: '#99c2df',
                    300: '#66a3cf',
                    400: '#3385bf',
                    500: '#0066af',
                    600: '#00528c',
                    700: '#003d69',
                    800: '#002946',
                    900: '#001423',
                    DEFAULT: '#003366',
                },
            },
        },
    },

    plugins: [forms],
};
