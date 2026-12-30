/** Login, dashboard admin, kelola pengguna, materi (dengan plugin forms). Build: npm run css:build */
module.exports = {
    content: ['./resources/views/**/*.blade.php', './public/js/robolearn-blocks.js'],
    plugins: [require('@tailwindcss/forms')],
};
