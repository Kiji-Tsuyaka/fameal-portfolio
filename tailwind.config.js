import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{js,ts,tsx}',
    ],

    theme: {
        extend: {
            colors: {
                cream: '#fbf5ec',
                latte: '#eadfc8',
                cocoa: '#3f342b',
                mocha: '#4a3c31',
                caramel: '#a36f45',
                sage: '#bfc9bd',
            },
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                soft: '0 18px 45px rgba(74, 60, 49, 0.10)',
            },
        },
    },

    plugins: [forms],
};
