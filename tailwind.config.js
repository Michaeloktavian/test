import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Playfair Display', 'serif'], // Font khas Photozone untuk heading
            },
            colors: {
                // Palet warna Sophia Bridal (terinspirasi Photozone)
                'photo': {
                    'cream': '#fef0e6',          // Background utama
                    'cream-dark': '#fce5d3',     // Background section/card
                    'orange': '#d4a574',          // Primary color
                    'orange-dark': '#b8895a',     // Hover state
                    'orange-light': '#e6c19c',    // Soft accent
                    'dark': '#0f1419',            // Text utama, footer
                    'gray': '#6c757d',            // Text sekunder
                    'gray-light': '#a8a8a8',      // Border, divider
                },
            },
            // Custom box-shadow ala wedding studio (lebih soft)
            boxShadow: {
                'soft': '0 2px 15px rgba(212, 165, 116, 0.1)',
                'card': '0 4px 20px rgba(15, 20, 25, 0.08)',
            },
        },
    },
    plugins: [forms],
};
