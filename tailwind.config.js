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
            },
            colors: {
                'kamoa-accent': '#f97316',
            },
        },
    },

    plugins: [
        forms,
        // Utility required by the project design.
        // Use `sidebar-gradient` as a class name (not `bg-sidebar-gradient`).
        function ({ addUtilities }) {
            addUtilities({
                '.sidebar-gradient': {
                    backgroundImage:
                        'linear-gradient(180deg, rgba(2,6,23,1) 0%, rgba(15,23,42,1) 45%, rgba(2,6,23,1) 100%)',
                },
            });
        },
    ],
};
