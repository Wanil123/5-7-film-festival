/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js"
    ],

    safelist: [
        {
            pattern: /bg|text-(noir|blanc|rouge|bleu|vert|rose|jaune)/,
            variants: ["hover"],
        },
    ],

    theme: {
        extend: {
            fontFamily: {
                karla: ["Karla", "sans-serif"],
            },

            colors: {
                noir: "#161615",
                blanc: "#F1F1F1",
                rouge: "#DD2E2A",
                bleu: "#005EA8",
                vert: "#349132",
                rose: "#EA9C98",
                jaune: "#F6A300",
                gris_pale: "#E5E5E5",
                gris: "#9B9B9B"
            },
        },
    },
    plugins: [
        require('flowbite/plugin')
    ],
};
