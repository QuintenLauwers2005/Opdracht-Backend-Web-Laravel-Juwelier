import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Huisstijl Juwelier Hendrickx (sinds 1973)
// ivoor papier, diep flessengroen en één champagnegouden accent.
const gold = {
    50: '#FAF6EE',
    100: '#F2E9D6',
    200: '#E6D4AE',
    300: '#D9C08A',
    400: '#C4A46B',
    500: '#A9874E',
    600: '#8F703D',
    700: '#745A31',
    800: '#5A4627',
    900: '#43341D',
    950: '#2A2012',
};

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Jost', ...defaultTheme.fontFamily.sans],
                serif: ['"Cormorant Garamond"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                ivory: '#F6F1E7',
                paper: '#FBF8F2',
                line: '#E4DACA',
                ink: {
                    DEFAULT: '#1C2421',
                    soft: '#4A524E',
                    muted: '#7A807C',
                },
                forest: {
                    DEFAULT: '#1F2E28',
                    deep: '#16221D',
                    light: '#2C3F37',
                },
                gold,
                // Vangnet: pagina's die nog 'indigo' gebruiken (admin, profiel, auth)
                // krijgen automatisch het gouden accent in plaats van paars.
                indigo: gold,
            },
            letterSpacing: {
                eyebrow: '0.28em',
            },
        },
    },

    plugins: [forms],
};
