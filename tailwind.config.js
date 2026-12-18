/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
            },
            colors: {
                /* Charte monochrome institutionnelle EvalPro :
                   couleur de marque unique #326B65 + neutres autorisés.
                   Toutes les échelles sémantiques dérivent de la marque ou des neutres,
                   aucune nouvelle teinte chromatique n'est introduite. */
                primary: {
                    50: '#F8FAFA',
                    100: '#F3F5F5',
                    200: '#E2E8E8',
                    300: '#D3E2E0',
                    400: '#6E8D89',
                    500: '#326B65',
                    600: '#326B65',
                    700: '#28544F',
                    800: '#1E3230',
                    900: '#18201F',
                },
                secondary: {
                    50: '#F8FAFA',
                    100: '#F3F5F5',
                    200: '#E2E8E8',
                    300: '#C9D2D1',
                    400: '#4A5554',
                    500: '#4A5554',
                    600: '#4A5554',
                    700: '#18201F',
                    800: '#18201F',
                    900: '#18201F',
                },
                success: {
                    50: '#F8FAFA',
                    100: '#E8F0EF',
                    200: '#D3E2E0',
                    300: '#6E8D89',
                    400: '#326B65',
                    500: '#326B65',
                    600: '#28544F',
                    700: '#28544F',
                    800: '#1E3230',
                    900: '#1E3230',
                },
                warning: {
                    50: '#F8FAFA',
                    100: '#F3F5F5',
                    200: '#E2E8E8',
                    300: '#C9D2D1',
                    400: '#4A5554',
                    500: '#4A5554',
                    600: '#4A5554',
                    700: '#18201F',
                    800: '#18201F',
                    900: '#18201F',
                },
                danger: {
                    50: '#F8FAFA',
                    100: '#F3F5F5',
                    200: '#E2E8E8',
                    300: '#C9D2D1',
                    400: '#4A5554',
                    500: '#18201F',
                    600: '#18201F',
                    700: '#18201F',
                    800: '#18201F',
                    900: '#18201F',
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.3s ease-out',
                'pulse-slow': 'pulse 3s infinite',
                'bounce-slow': 'bounce 2s infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
            },
            boxShadow: {
                'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                'hover': '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
            },
            borderRadius: {
                'xl': '1rem',
                '2xl': '1.5rem',
            },
        },
    },

    plugins: [],
};
