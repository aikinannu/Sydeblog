( function() {
    if ( typeof wp === 'undefined' || ! wp.customize ) return;

    var docEl = document.documentElement;

    function mapFontChoice( v ) {
        if ( v === 'inter' ) return "'Inter', sans-serif";
        if ( v === 'system' ) return "system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif";
        return "'Playfair Display', serif";
    }

    // Page layout (boxed | wide)
    wp.customize('page_layout', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('layout-boxed','layout-wide');
            document.body.classList.add('layout-' + newVal);
        });
    });

    // Content alignment (left | center | justify)
    wp.customize('content_alignment', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('content-align-left','content-align-center','content-align-justify');
            document.body.classList.add('content-align-' + newVal);
        });
    });

    // Container width
    wp.customize('container_max_width', function( value ) {
        value.bind(function(newVal) {
            docEl.style.setProperty('--container-max-width', newVal + 'px');
        });
    });

    // Base font size
    wp.customize('base_font_size', function( value ) {
        value.bind(function(newVal) {
            docEl.style.setProperty('--base-font-size', newVal + 'px');
        });
    });

    // Body line height
    wp.customize('body_line_height', function( value ) {
        value.bind(function(newVal) {
            docEl.style.setProperty('--body-line-height', newVal);
        });
    });

    // Headings sizes
    wp.customize('h1_size', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--h1-size', newVal + 'px'); }); });
    wp.customize('h2_size', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--h2-size', newVal + 'px'); }); });
    wp.customize('h3_size', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--h3-size', newVal + 'px'); }); });

    // Spacing
    wp.customize('block_gap', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--block-gap', newVal + 'px'); }); });
    wp.customize('card_padding', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--card-padding', newVal + 'px'); }); });

    // Post hero overlay vertical offset (pixels from bottom on desktop)
    wp.customize('post_hero_overlay_bottom', function( value ) {
        value.bind(function(newVal) {
            docEl.style.setProperty('--post-hero-overlay-bottom', newVal + 'px');
        });
    });

    // Colors
    wp.customize('primary_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--primary', newVal); docEl.style.setProperty('--primary-color', newVal); }); });
    wp.customize('accent_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--accent', newVal); docEl.style.setProperty('--accent-color', newVal); }); });
    wp.customize('button_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--button-color', newVal); }); });
    wp.customize('header_bg_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--header-bg', newVal); }); });
    wp.customize('breaking_bg_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--breaking-bg', newVal); }); });
    wp.customize('footer_bg_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--footer-bg', newVal); }); });
    wp.customize('footer_text_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--footer-text', newVal); }); });
    wp.customize('heading_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--heading-color', newVal); }); });
    wp.customize('body_text_color', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--body-color', newVal); }); });

    // Heading font family
    wp.customize('heading_font', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--heading-font-family', mapFontChoice(newVal)); }); });

    // Constrain hero content
    wp.customize('hero_constrain', function( value ) {
        value.bind(function(newVal) {
            if ( newVal ) document.body.classList.add('hero-constrain'); else document.body.classList.remove('hero-constrain');
        });
    });

    // Sidebar sizing and spacing
    wp.customize('sidebar_featured_image_width', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-featured-image-width', newVal + 'px'); }); });
    wp.customize('sidebar_featured_image_height', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-featured-image-height', newVal + 'px'); }); });
    wp.customize('sidebar_trend_image_size', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-trend-image-size', newVal + 'px'); }); });
    wp.customize('sidebar_title_size', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-title-size', newVal + 'px'); }); });
    wp.customize('sidebar_card_gap', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-card-gap', newVal + 'px'); }); });

    // Additional sidebar preview bindings
    wp.customize('sidebar_card_padding', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-card-padding', newVal + 'px'); }); });
    wp.customize('sidebar_image_fit', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--sidebar-image-fit', newVal); }); });

    // Toggle body class for previewing featured widget visibility
    wp.customize('sidebar_show_featured', function( value ) { value.bind(function(newVal) { if ( newVal ) document.body.classList.add('has-sidebar-featured'); else document.body.classList.remove('has-sidebar-featured'); }); });

    // Per-context width controls (post, homepage, sidebar)
    wp.customize('post_content_width', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('post-width-narrow','post-width-wide','post-width-full');
            document.body.classList.add('post-width-' + newVal);
        });
    });
    wp.customize('post_content_alignment', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('post-content-align-left','post-content-align-center','post-content-align-justify');
            document.body.classList.add('post-content-align-' + newVal);
        });
    });

    wp.customize('homepage_content_width', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('home-width-narrow','home-width-wide','home-width-full');
            document.body.classList.add('home-width-' + newVal);
        });
    });
    wp.customize('homepage_content_alignment', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('home-content-align-left','home-content-align-center','home-content-align-justify');
            document.body.classList.add('home-content-align-' + newVal);
        });
    });

    // Homepage spacing controls preview
    wp.customize('homepage_inner_padding', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--homepage-inner-padding', newVal + 'px'); }); });
    wp.customize('homepage_grid_gap', function( value ) { value.bind(function(newVal) { docEl.style.setProperty('--homepage-grid-gap', newVal + 'px'); }); });

    wp.customize('sidebar_content_width', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('sidebar-width-narrow','sidebar-width-wide','sidebar-width-full');
            document.body.classList.add('sidebar-width-' + newVal);
        });
    });
    wp.customize('sidebar_content_alignment', function( value ) {
        value.bind(function(newVal) {
            document.body.classList.remove('sidebar-content-align-left','sidebar-content-align-center','sidebar-content-align-justify');
            document.body.classList.add('sidebar-content-align-' + newVal);
        });
    });

})();

// Live-preview bindings for logo size/shape and site identity
(function(){
    if ( typeof wp === 'undefined' || ! wp.customize ) return;
    var docEl = document.documentElement;

    wp.customize('logo_size', function( value ) {
        value.bind(function(newVal) {
            docEl.style.setProperty('--logo-size', newVal + 'px');
        });
    });

    wp.customize('site_title_size', function( value ) {
        value.bind(function(newVal) {
            docEl.style.setProperty('--site-title-size', newVal + 'px');
        });
    });

    wp.customize('logo_shape', function( value ) {
        value.bind(function(newVal) {
            var br = (newVal === 'round') ? '50%' : '0%';
            docEl.style.setProperty('--logo-border-radius', br);
        });
    });

    // Site title and tagline live preview
    wp.customize('blogname', function(value) {
        value.bind(function(newVal) {
            var el = document.querySelector('.site-title');
            if ( el ) el.textContent = newVal;
        });
    });
    wp.customize('blogdescription', function(value) {
        value.bind(function(newVal) {
            var el = document.querySelector('.site-tagline');
            if ( el ) el.textContent = newVal;
        });
    });
})();
