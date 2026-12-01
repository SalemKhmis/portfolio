/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                clay: {
                    cream: '#FAF7F2',
                    beige: '#F3ECE2',
                    sand: '#E2D4C0',
                    terracotta: '#B35434',
                    'terracotta-dark': '#944125',
                    brown: '#5C4033',
                    charcoal: '#221F1D',
                    muted: '#5A524C',
                },
            },
            fontFamily: {
                serif: ['"Cormorant Garamond"', 'Amiri', 'Georgia', 'serif'],
                sans: ['"Plus Jakarta Sans"', '"IBM Plex Sans Arabic"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                arabic: ['"IBM Plex Sans Arabic"', 'Amiri', 'Tahoma', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
