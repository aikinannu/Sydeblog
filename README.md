SydeBlog Pro — Theme README

Overview

SydeBlog Pro is a premium modern blog theme focused on editorial layout, performance, and accessibility.

Quick setup

1. Copy the `sydeblog` folder into `wp-content/themes/`.
2. Activate the theme in the WordPress admin under Appearance → Themes.
3. (Optional) Install recommended plugins: Elementor, One Click Demo Import.

Building assets

- CSS and JS are authored in `style.css` and `assets/js/theme.js`.
- To build minified assets (requires Node):

```bash
npm install
npm run build
```

Localization

- Translation files live in the `languages/` folder. The theme loads the `sydeblog` textdomain.
- To generate a POT file use your preferred i18n tooling (e.g., WP-CLI `wp i18n make-pot`).

Security & Accessibility

- Template outputs are escaped where appropriate (`esc_html`, `esc_url`, etc.).
- Forms include accessible labels and landmarks.

Support

For premium support and licensing questions, see `inc/license.php` and the theme options in the Customizer.

Changelog

- 1.3 (Refined): i18n support, safer output escaping, improved header/footer accessibility, safer JS rendering, theme.json added.
