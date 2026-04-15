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
                'library-navy': '#0D1B2A',
                'library-dark': '#1B2838',
                'library-mid': '#243447',
                'library-cream': '#F5F1E6',
                'library-parchment': '#EDE8D8',
                'library-gold': '#C9A94E',
                'library-gold-light': '#D4B95E',
                'library-brown': '#8B7355',
                'library-text': '#2C2419',
                'library-burgundy': '#8B2252',
                'library-teal': '#2D6A5A',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
                display: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            boxShadow: {
                'warm': '0 2px 8px rgba(44, 36, 25, 0.08)',
                'warm-md': '0 4px 16px rgba(44, 36, 25, 0.10)',
                'warm-lg': '0 8px 30px rgba(44, 36, 25, 0.12)',
                'warm-xl': '0 12px 40px rgba(44, 36, 25, 0.15)',
                'gold-glow': '0 0 15px rgba(201, 169, 78, 0.15)',
            },
        },
    },

    plugins: [forms],
};
