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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Space Grotesk"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // DEFAULT passes WCAG AA (>= 4.5:1) with white text and on white/gray-50.
                brand: {
                    50: '#ECF8EF',
                    100: '#D9F2DA',
                    400: '#6EC968', // for brand text on dark surfaces
                    DEFAULT: '#357A30',
                    700: '#2B6527',
                    800: '#046B22',
                    900: '#23612D',
                },
                surface: '#F9FAFB',
                ink: '#0D1117',
            },
        },
    },

    plugins: [forms],
};
