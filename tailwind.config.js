import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
    theme: {
        extend: {
            colors: {
                primary: "#1E3A8A",
                secondary: "#0F172A",
                accent: "#2563EB",
                surface: "#F8FAFC",
            },
        },
    },
    plugins: [],
};
