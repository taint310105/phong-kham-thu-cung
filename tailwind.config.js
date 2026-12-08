import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Design tokens generated with the UI/UX Pro Max skill.
 *
 * Direction: "Trust & Authority + Conversion" with a warm, friendly
 * clinic feel. Palette: caring teal (#0D9488) + warm orange CTA (#EA580C).
 * Type: Varela Round (display) + Nunito Sans (body).
 *
 * @type {import('tailwindcss').Config}
 */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Nunito Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Varela Round"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Brand scale (design-system primary #0D9488)
                brand: {
                    50: '#f0fdfa',
                    100: '#ccfbf1',
                    200: '#99f6e4',
                    300: '#5eead4',
                    400: '#2dd4bf',
                    500: '#14b8a6',
                    600: '#0d9488',
                    700: '#0f766e',
                    800: '#115e59',
                    900: '#134e4a',
                    950: '#042f2e',
                },
                // Warm accent used only for primary calls to action
                accent: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#fb923c',
                    500: '#f97316',
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#7c2d12',
                },
                ink: {
                    DEFAULT: '#134e4a',
                    soft: '#475569',
                },
                // Keep legacy `emerald-*` utilities on-brand instead of
                // restyling every view at once.
                emerald: {
                    50: '#f0fdfa',
                    100: '#ccfbf1',
                    200: '#99f6e4',
                    300: '#5eead4',
                    400: '#2dd4bf',
                    500: '#14b8a6',
                    600: '#0d9488',
                    700: '#0f766e',
                    800: '#115e59',
                    900: '#134e4a',
                    950: '#042f2e',
                },
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            boxShadow: {
                clay: '0 18px 40px -18px rgba(13, 148, 136, 0.35), 0 6px 16px -8px rgba(15, 118, 110, 0.2)',
                'clay-sm': '0 10px 24px -14px rgba(13, 148, 136, 0.4)',
                'clay-lg': '0 30px 60px -24px rgba(13, 148, 136, 0.45)',
                'inner-soft': 'inset 0 2px 4px rgba(255, 255, 255, 0.65), inset 0 -2px 4px rgba(15, 118, 110, 0.08)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '0.55' },
                    '50%': { opacity: '1' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.7s ease-out both',
                float: 'float 6s ease-in-out infinite',
                'pulse-soft': 'pulse-soft 3s ease-in-out infinite',
            },
            backgroundImage: {
                'dot-grid': 'radial-gradient(circle at 1px 1px, rgba(255,255,255,0.18) 1px, transparent 0)',
            },
        },
    },

    plugins: [forms],
};
