/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './app/Filament/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#862B7A',
                    50: '#f9f0f8',
                    100: '#f3e1f1',
                    200: '#e7c3e3',
                    300: '#d49cce',
                    400: '#bb6db2',
                    500: '#862B7A',
                    600: '#762569',
                    700: '#611e57',
                    800: '#4d1845',
                    900: '#3a1234',
                },
                accent: {
                    DEFAULT: '#FFBC01',
                    50: '#fff9e6',
                    100: '#fff3cc',
                    200: '#ffe799',
                    300: '#ffdb66',
                    400: '#ffcf33',
                    500: '#FFBC01',
                    600: '#cc9601',
                    700: '#997101',
                    800: '#664b00',
                    900: '#332600',
                },
                ink: {
                    DEFAULT: '#1A1A1A',
                    soft: '#6B6B6B',
                },
                surface: '#F7F5F8',
            },
            fontFamily: {
                display: ['"Playfair Display"', 'serif'],
                sans: ['Inter', 'sans-serif'],
            },
        },
    },
    plugins: [],
};

