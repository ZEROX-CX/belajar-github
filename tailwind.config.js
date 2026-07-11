/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.{blade.php,js}',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      colors: {
    //    'putih': '#D9D9D9',
    //    'merah': '#D92243',
      },
      spacing: {
        // Tambahkan custom spacing di sini jika perlu
      },
    },
  },
  plugins: [],
}
