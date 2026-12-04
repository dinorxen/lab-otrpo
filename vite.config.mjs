import forms from '@tailwindcss/forms';
import autoprefixer from 'autoprefixer';
import laravel from 'laravel-vite-plugin';
import tailwindcss from 'tailwindcss';
import defaultTheme from 'tailwindcss/defaultTheme.js';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/breeze.css', 'resources/js/breeze.js'],
            refresh: true,
        }),
    ],
    css: {
        postcss: {
            plugins: [
                tailwindcss({
                    content: ['./resources/views/**/*.blade.php'],
                    theme: {
                        extend: {
                            fontFamily: {
                                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                            },
                        },
                    },
                    plugins: [forms],
                }),
                autoprefixer(),
            ],
        },
    },
});
