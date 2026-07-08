// tailwind.config.js
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        script: ['"Dancing Script"', 'cursive'],
      },
      colors: {
        // Paleta "Ateliah Design System v1". O texto de prototipo/conceito.md
        // define ateliah-600 como #843D66, mas o valor real usado nas
        // imagens do protótipo (sidebar, botões — amostrado via PIL em
        // prototipo1.png/prototipo2.png) é mais dessaturado: ~#805064.
        // 600/700/primary/primary-dark seguem a imagem (fonte de verdade
        // visual); o resto da escala mantém o texto.
        ateliah: {
          50: '#F8EEF4',
          100: '#F1DCE8',
          200: '#E3B9D1',
          500: '#9B4F7A',
          600: '#805064',
          700: '#664050',
          900: '#321728',
        },
        primary: '#805064', // ateliah-600 (amostrado do protótipo)
        'primary-dark': '#664050', // ateliah-700 (hover)
        secondary: '#E3B9D1', // ateliah-200
        surface: '#FEF7F4', // fundo principal — amostrado do protótipo (texto do conceito.md dizia #FBF8F5, mais acinzentado)
        text: '#321728', // ateliah-900
        border: '#E7E2DE', // stone-100 aproximado
        success: '#6BAE75',
        error: '#D66A6A',
      },
      boxShadow: {
        soft: '0 10px 30px rgba(50, 23, 40, .08)',
      },
    },
  },
  plugins: [],
}
