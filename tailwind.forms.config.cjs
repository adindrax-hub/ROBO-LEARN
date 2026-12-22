/** Login, dashboard admin, kelola pengguna, materi (dengan plugin forms). Build: npm run css:build */
module.exports = {
    content: ['./resources/views/**/*.blade.php'],
    plugins: [require('@tailwindcss/forms')],
};
