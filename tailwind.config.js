/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./*.php', './includes/**/*.php', './config/*.php', './assets/js/main.js', './vercel/**/*.js'],
  theme: {
    extend: {
      colors: {
        // Navy-indigo neutrals (ink-950 = deep navy sections and headings)
        ink: {
          950: '#071631', 900: '#0B1D40', 850: '#0F2450', 800: '#152C5E', 700: '#233B6E', 600: '#3B4E7C',
          500: '#5E6B7D', 400: '#8A94A6', 300: '#B5BCC8', 200: '#D9DCE1', 100: '#ECEEF2', 50: '#F6F7F9',
        },
        paper: { DEFAULT: '#F3F5F9', 2: '#E9EDF3', 3: '#D9DCE1' },
        signal: { DEFAULT: '#1A73E8', 600: '#1662C9', 700: '#124FA3', 200: '#B9D5F8', 100: '#DCEAFC', 50: '#EEF5FE' },
        sun: { DEFAULT: '#F5C542', 600: '#D9A43A', 100: '#FDF3D6' },
        abyss: { DEFAULT: '#061127', 2: '#0A1A38' },
        phosphor: { DEFAULT: '#22C983', 100: '#D9F7E9' },
      },
      fontFamily: {
        display: ['"Outfit"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        sans: ['"Inter"', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
        mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Consolas', 'monospace'],
      },
      fontSize: {
        'display-xl': ['clamp(2.35rem, 1.5rem + 3.4vw, 4.1rem)', { lineHeight: '1.04', letterSpacing: '-0.025em' }],
        'display-lg': ['clamp(1.9rem, 1.35rem + 2.1vw, 3rem)', { lineHeight: '1.08', letterSpacing: '-0.022em' }],
        'display-md': ['clamp(1.5rem, 1.2rem + 1.1vw, 2.1rem)', { lineHeight: '1.14', letterSpacing: '-0.015em' }],
      },
      maxWidth: { site: '1240px' },
      boxShadow: {
        card: '0 1px 2px rgba(7,22,49,.04), 0 10px 30px -12px rgba(7,22,49,.14)',
        lift: '0 2px 4px rgba(7,22,49,.05), 0 24px 50px -18px rgba(7,22,49,.28)',
        glow: '0 10px 24px -8px rgba(217,164,58,.6)',
        blue: '0 10px 24px -8px rgba(26,115,232,.55)',
        sun: '0 10px 24px -8px rgba(217,164,58,.6)',
      },
      borderRadius: { sm: '6px', DEFAULT: '10px', md: '14px', lg: '18px', xl: '24px', '2xl': '30px' },
    },
  },
  plugins: [],
};
