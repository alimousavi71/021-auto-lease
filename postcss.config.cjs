const purgecss = require("@fullhuman/postcss-purgecss");

module.exports = {
    plugins: [
        require("postcss-import"),
        purgecss.default({
            content: [
                "./app/**/*.php",
                "./resources/views/**/*.php",
                "./resources/views/**/*.blade.php",
                "./public/assets/**/*.js",
                "./public/assets/**/*.html",
                "./resources/js/**/*.js",
            ],
            css: ["./public/assets/css/**/*.css", "./resources/css/**/*.css"],
            safelist: [
                // Add any CSS classes you want to keep even if not found in content
                /^fa-/, // FontAwesome classes
                /^swiper-/, // Swiper classes
                /^fancybox-/, // Fancybox classes
                /^nice-select-/, // Nice Select classes
                /^bootstrap-/, // Bootstrap classes
                "active",
                "show",
                "hide",
                "fade",
                "collapse",
                "collapsing",
            ],
        }),
        require("cssnano")({
            preset: [
                "default",
                {
                    discardComments: {
                        removeAll: true,
                    },
                },
            ],
        }),
    ],
    map: {
        inline: false,
    },
};
