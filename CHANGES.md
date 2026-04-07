CHANGES
=======

v1.3 -> Premium polish (2026-04-06)

- Header
  - Removed duplicate mobile controls and decluttered header.
  - Added a skip link (`#main-content`) for keyboard users.
  - Added `id="menuToggle"` and ARIA attributes for improved accessibility.
  - Wrapped primary menu in `<nav id="primaryMenu">` for consistent scripting.

- Navigation
  - Horizontal-scrolling `primary-menu` now supports keyboard navigation (Arrow/ Home/ End).
  - Focus-visible styles and scroll gradient indicators added for discoverability.

- Styles & Accessibility
  - Added `:focus-visible` defaults and reduced-motion support (`prefers-reduced-motion`).
  - Prevented BREAKING label overlap with padding and z-index fixes.
  - Improved footer and header spacing for mobile devices.

- Templates
  - Ensured `id="main-content"` is present on main templates (`index`, `page`, `single`, `front-page`) to support skip links.

- Performance & Security
  - Versioned `main-style` using `filemtime()` for better caching.
  - Added preconnect hints for Google Fonts and deferred non-critical scripts.
  - Added `rel="noopener noreferrer"` to external social links.

- JS
  - Added scroll indicator toggles and keyboard handling for the primary menu.

Notes
-----
- Run a full cross-device QA pass (desktop, tablet, mobile) to verify spacing, menu behavior, and reduced-motion results.
- Optional next steps: add skip-link target to other template parts, bundle/minify assets, and add unit visual tests/screenshots.
