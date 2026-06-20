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
            colors: {
                primary: '#7dd3fc',        /* sky-300  - pastel blue */
                'primary-dark': '#0369a1', /* sky-700  - deep sky blue */
                'primary-mid': '#38bdf8',  /* sky-400  - mid sky */
                background: '#f0f9ff',     /* sky-50   - very light sky */
                accent: '#e0f2fe',         /* sky-100  - pastel blue accent */
                'text-dark': '#0c4a6e',    /* sky-900  - dark navy */
                'text-muted': '#075985',   /* sky-800  - muted navy */
            },
            fontFamily: {
                sans: ['Inter', 'Poppins', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
