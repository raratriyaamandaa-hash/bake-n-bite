/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './app/Filament/**/*.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                'brown-dark': '#4A2C1B',
                'brown-warm': '#8B5A2B',
                'brown-golden': '#C27A3E',
                'cream': '#F9F3EA',
            },
            fontFamily: {
                'playfair': ['Playfair Display', 'serif'],
            },
        },
    },
    plugins: [],
}