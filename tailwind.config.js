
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
                psalm: {
                    primary: '#15803D',   // Green 700
                    secondary: '#16A34A', // Green 600
                    accent: '#10B981',    // Emerald 500
                    light: '#DCFCE7',     // Green 100
                },
            },
        },
    },

    plugins: [forms],
};
