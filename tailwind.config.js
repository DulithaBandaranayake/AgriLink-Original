/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                primary: '#4CAF50',
                'primary-dark': '#388E3C',
                'background-light': '#F1F8E9',
                'background-dark': '#1B261A',
                'text-light': '#333333',
                'text-dark': '#E0E0E0',
                'accent-brown': '#795548',
            },
            fontFamily: {
                display: ["Public Sans", "sans-serif"],
            },
            borderRadius: {
                DEFAULT: '0.25rem',
                lg: '0.5rem',
                xl: '0.75rem',
                full: '9999px',
            },
        },
    },
    plugins: [],
}