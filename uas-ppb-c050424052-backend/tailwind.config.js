import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                background: '#0B0F19',
                surface: '#131A2A',
                'surface-elevated': '#1B2438',
                border: '#263041',
                primary: {
                    DEFAULT: '#6366F1',
                    light: '#22D3EE',
                },
                'primary-alt': '#22D3EE',
                secondary: '#A855F7',
                success: '#22C55E',
                warning: '#F59E0B',
                danger: '#EF4444',
                'text-primary': '#E5E7EB',
                'text-muted': '#94A3B8',
            },
            boxShadow: {
                glow: '0 0 20px rgba(99,102,241,0.25)',
                glowStrong: '0 0 30px rgba(34,211,238,0.25)',
            },
            backdropBlur: {
                xs: '2px',
            },
            backgroundImage: {
                'gradient-primary': 'linear-gradient(90deg, #6366F1 0%, #22D3EE 100%)',
            },
        },
    },

    plugins: [forms],
};
