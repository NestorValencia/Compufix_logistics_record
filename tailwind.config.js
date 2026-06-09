import defaultTheme from 'tailwindcss/defaultTheme';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                // Tonos inspirados en la UI de Gemini
                gemini: {
                    light: '#e8f0fe', // Fondo suave
                    blue: '#1a73e8',  // Azul principal
                    dark: '#1557b0',  // Azul para hovers
                },
                // Tonos morados solicitados
                mystic: {
                    light: '#f3e8ff', // Morado muy suave para tarjetas o fondos secundarios
                    purple: '#9333ea', // Morado vibrante para botones o acentos
                    dark: '#7e22ce',  // Morado profundo
                },
                surface: '#ffffff',
                background: '#f8f9fa', // Gris casi blanco para que resalten las tarjetas
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [require('@tailwindcss/forms')],
};