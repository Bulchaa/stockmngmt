/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './application/views/**/*.php',
    './application/controllers/**/*.php',
    './assets/js/**/*.js',
    './site.html',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'Helvetica', 'Arial', 'sans-serif'],
        script: ['Pacifico', 'cursive'],
      },
      colors: {
        brand: {
          50: '#eef2ff',
          100: '#e0e7ff',
          200: '#c7d2fe',
          300: '#a5b4fc',
          400: '#818cf8',
          500: '#6366f1',
          600: '#4f46e5',
          700: '#4338ca',
          800: '#3730a3',
          900: '#312e81',
        },
      },
      boxShadow: {
        card: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 12px 32px -12px rgb(15 23 42 / 0.18)',
        'card-hover': '0 20px 45px -18px rgb(79 70 229 / 0.35)',
      },
      borderRadius: {
        '2xl': '1rem',
        '3xl': '1.5rem',
      },
      animation: {
        float: 'float 5s ease-in-out infinite',
        'float-slow': 'float 7s ease-in-out infinite',
        'pulse-slow': 'pulse 3s ease-in-out infinite',
      },
      keyframes: {
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-15px)' },
        },
      },
    },
  },
  plugins: [],
  safelist: [
    'modal-open',
    'modal-backdrop',
    'modal-content',
    'modal-dialog',
    'modal-header',
    'modal-body',
    'modal-footer',
    'modal-title',
    'sidebar-open',
    'menu-open',
    'active',
    'in',
    'fade',
    'collapse',
    'collapsing',
    'btn-process-status',
    { pattern: /^dataTables_/ },
    { pattern: /^paginate_/ },
    { pattern: /^modal-/ },
  ],
};
