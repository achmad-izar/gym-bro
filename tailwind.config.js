import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", "Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                "lime-accent": "#CCFF00",
                "dark-bg": "#0D0D0D",
                "dark-card": "#121212",
                "dark-inner": "#181818",
                "dark-border": "#262626",
                "dark-input": "#1A1A1A",
            },
        },
    },

    plugins: [forms],
};
