/** @type {import('tailwindcss').Config} config */
const config = {
  content: ['./app/**/*.php', './resources/**/*.{php,vue,js}'],
  theme: {
    extend: {
      fontFamily: {
        sans: 'Public Sans, sans-serif',
        'open-sans': ['"Open Sans"', 'sans-serif'],
        'helv-neue-bold': ['"Helvetica Neue Bold"', 'sans-serif'],
        'helv-neue': ['"Helvetica Neue"', 'sans-serif'],
        'helv-neue-med': ['"Helvetica Neue Medium"', 'sans-serif'],
        'helv-neue-light': ['"Helvetica Neue Light"', 'sans-serif']
      },
      fontSize: {
        'body-xs': ['0.875rem', {
            lineHeight: '1.25rem',
            fontWeight: '400',
        }],
        'body-s': ['1rem', {
            lineHeight: '1.25rem',
            fontWeight: '400',
        }],
        'body-l': ['1.5rem', {
            lineHeight: '1.5rem',
        }],
        'body-xl': ['3rem', {
          lineHeight: '3rem',
          fontWeight: '700',
        }],
        'h3': ['2.5rem', {
            lineHeight: '2.5rem',
            fontWeight: '700',
        }],
        'h2': ['3rem', {
            lineHeight: '3rem',
            fontWeight: '700',
        }],
        'h2-mobile': ['1.875rem', {
            lineHeight: '35px'
        }],
        'h1': ['3.5rem', {
            lineHeight: '3.625rem',
            fontWeight: '700',
        }],
        'h1-mobile': ['2.375rem', {
            lineHeight: '2.375rem',
            fontWeight: '200',
        }],

    },
    colors: {
      grey: {
          700: '#16191D',
          300: '#F6F5F5',
          100: '#D8D8D8'
      },
  },
    },
  },
  plugins: [],
};

export default config;
