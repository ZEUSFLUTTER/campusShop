import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import colors from 'tailwindcss/colors';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Remplace les bleus, indigos par le violet demandé
                indigo: colors.violet,
                blue: colors.violet,
                // Assombrit les gris pour un contraste strict 'Noir et Blanc'
                slate: colors.zinc,
                gray: colors.zinc,
            },
        },
    },

    plugins: [forms],
};
