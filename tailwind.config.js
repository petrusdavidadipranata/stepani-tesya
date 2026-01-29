/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        // Kita definisikan font 'serif' kita sendiri
        serif: ['"Playfair Display"', 'serif'],
        sans: ['"Inter"', 'sans-serif'],
      },
      colors: {
        'gold-accent': '#D4AF37', // Warna emas untuk kesan mewah
        'dark-charcoal': '#1A1A1A',
      }
    },
  },
  plugins: [],
}