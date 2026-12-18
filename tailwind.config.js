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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Cormorant Garamond"', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                paper: '#FAF7F2',
                linen: '#F2ECE2',
                ink: {
                    DEFAULT: '#1C1714',
                    soft: '#3B332E',
                },
                taupe: {
                    DEFAULT: '#6B6058',
                    light: '#91857C',
                },
                wine: {
                    DEFAULT: '#7C2232',
                    dark: '#611825',
                    soft: '#F8EEF0',
                },
                gold: {
                    DEFAULT: '#B48D48',
                    foil: '#F1DAA0',
                    soft: '#F6EFE1',
                },
            },
        },
    },

    plugins: [forms],
};
