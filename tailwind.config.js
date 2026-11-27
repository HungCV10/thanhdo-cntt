/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './app/**/*.php',
  ],
  safelist: [
    'lg:grid-cols-1',
    'lg:grid-cols-2',
    'lg:grid-cols-3',
    'lg:grid-cols-4',
    'lg:grid-cols-5',
    'lg:grid-cols-6',
  ],
  theme: {
    extend: {
      colors: {
        // Hệ màu nhận diện thương hiệu Trường Đại học Thành Đô (TDU)
        tdu: {
          navy:   '#002b5c', // Xanh navy đậm (Top bar / Footer)
          blue:   '#003876', // Xanh dương truyền thống chủ đạo Đại học Thành Đô
          royal:  '#0054a6', // Xanh dương tươi bổ trợ
          orange: '#f37021', // Cam năng động Thành Đô (Nút CTA / Điểm nhấn)
          gold:   '#fbbf24', // Vàng hoa sen tri thức
        },
        primary: {
          50:  '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#0054a6',
          600: '#00468c',
          700: '#003876',
          800: '#002b5c',
          900: '#001f42',
          950: '#001229',
        },
      },
      fontFamily: {
        sans: ['Be Vietnam Pro', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
