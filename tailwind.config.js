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
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Playfair Display"', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                navy: {
                    50: '#f2f5fa',
                    100: '#e5ebf4',
                    200: '#c8d4e6',
                    300: '#9db0cd',
                    400: '#6c85ac',
                    500: '#4b6590',
                    600: '#3a4f75',
                    700: '#2b3c5c',
                    800: '#152a4a',
                    900: '#0b1c37',
                    950: '#060f22',
                },
                gold: {
                    50: '#fdf9ec',
                    100: '#faf0cd',
                    200: '#f4e2a1',
                    300: '#ebcd6f',
                    400: '#d4af37',
                    500: '#c69b2e',
                    600: '#a87f24',
                    700: '#876320',
                    800: '#705220',
                    900: '#5f451f',
                    950: '#37260d',
                },
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-14px)' },
                },
            },
            animation: {
                float: 'float 6s ease-in-out infinite',
            },
            boxShadow: {
                'gold-glow': '0 20px 60px -20px rgba(212, 175, 55, 0.35)',
            },
        },
    },

    plugins: [forms],
};
