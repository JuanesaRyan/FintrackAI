/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ['./resources/views/**/*.blade.php'],
    theme: {
        extend: {
            colors: {
                ink: { DEFAULT: '#101B33', 2: '#18264A', 3: '#24345E' },
                paper: { DEFAULT: '#F4F5F7', 2: '#FFFFFF', line: '#E2E5EC' },
                brass: { DEFAULT: '#B8892B', light: '#E2C27A', dark: '#8C6518' },
                forest: { DEFAULT: '#2F7A5B', soft: '#E3F0EA' },
                brick: { DEFAULT: '#B4483A', soft: '#F6E4E1' },
                // fog meets 4.5:1 on paper; fog-2 is for dark (ink) surfaces only.
                fog: { DEFAULT: '#646D82', 2: '#9AA1B2' },
            },
            fontFamily: {
                display: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'],
                sans: ['Geist', 'system-ui', 'sans-serif'],
            },
        },
    },
};
