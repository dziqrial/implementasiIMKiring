/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                primary: '#C49A2A',
                dark: '#3B2F2F',
                surface: '#5C4A32',
                bg: '#F5F0E8',
                'text-muted': '#7A6A5A',
                success: '#4CAF77',
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
            maxWidth: {
                'mobile': '390px',
            },
        },
    },
    plugins: [],
};
