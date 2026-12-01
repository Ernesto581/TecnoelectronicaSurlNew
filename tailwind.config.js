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
                // Archivo is a variable font with a width axis: `font-wide` (see app.css) switches it to the expanded display voice.
                sans: ['Archivo', ...defaultTheme.fontFamily.sans],
                display: ['Archivo', ...defaultTheme.fontFamily.sans],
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
                // Workshop palette used by the public site. Contrast notes are against the backgrounds each token is meant for.
                te: {
                    ink: '#141613',          // body text, 17:1 on ground
                    ground: '#F2F3EF',       // page background
                    line: '#D6D9D0',         // card borders
                    rule: '#C9CDC3',         // dividers and chip borders
                    muted: '#4A5046',        // secondary text, 7.4:1 on ground
                    dark: '#121411',         // dark bands and footer
                    'dark-line': '#2C3129',  // dividers on dark
                    'dark-muted': '#A7AFA2', // secondary text on dark, 8:1
                    green: '#46A040',        // logo green: fills and buttons, always with ink text (white fails)
                    'green-hover': '#58B44B',
                    'green-ink': '#2B6B22',  // green text and links on light, 5.8:1 on ground
                    'green-soft': '#8FD383', // green text on dark
                    'green-tint': '#E2F0DE', // selected chip background
                    cyan: '#00A3D9',
                    magenta: '#E0218A',
                    yellow: '#FFD400',
                },
            },
            maxWidth: {
                page: '1280px',
            },
            height: {
                header: '72px',
            },
            spacing: {
                header: '72px',
            },
        },
    },

    plugins: [forms],
};
