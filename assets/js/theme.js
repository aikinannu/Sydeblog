document.addEventListener('DOMContentLoaded', function () {

    /* =========================
       HERO SLIDER
    ========================= */
    const hero = document.querySelector('.hero-carousel');
    const slides = hero ? Array.from(hero.querySelectorAll('.hero-slide')) : Array.from(document.querySelectorAll('.hero-slide'));
    let activeSlide = 0;
    let slideTimer;

    const createAnnouncer = () => {
        if (window.heroAnnouncer) return window.heroAnnouncer;
        const ann = document.createElement('div');
        ann.setAttribute('aria-live', 'polite');
        ann.className = 'screen-reader-text';
        ann.style.position = 'absolute';
        ann.style.left = '-9999px';
        ann.style.width = '1px';
        ann.style.height = '1px';
        ann.style.overflow = 'hidden';
        ann.style.clip = 'rect(1px, 1px, 1px, 1px)';
        document.body.appendChild(ann);
        window.heroAnnouncer = ann;
        return ann;
    };

    function showSlide(index) {
        if (!slides.length) return;
        activeSlide = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('active', i === activeSlide));
        try {
            const titleEl = slides[activeSlide].querySelector('h1, h2, .hero-title');
            const title = titleEl ? titleEl.textContent.trim() : '';
            const ann = createAnnouncer();
            ann.textContent = (title ? title + ' — ' : '') + 'Slide ' + (activeSlide + 1) + ' of ' + slides.length;
        } catch (e) { /* silent */ }
    }

    function nextSlide() { showSlide(activeSlide + 1); }
    function previousSlide() { showSlide(activeSlide - 1); }

    if (slides.length) {
        showSlide(activeSlide);
        slideTimer = setInterval(nextSlide, 6000);

        if (hero) {
            hero.addEventListener('mouseenter', () => clearInterval(slideTimer));
            hero.addEventListener('mouseleave', () => {
                clearInterval(slideTimer);
                slideTimer = setInterval(nextSlide, 6000);
            });

            hero.setAttribute('tabindex', '0');
            hero.setAttribute('role', 'region');
            hero.setAttribute('aria-label', hero.getAttribute('aria-label') || 'Featured stories');

            hero.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight') { e.preventDefault(); nextSlide(); }
                else if (e.key === 'ArrowLeft') { e.preventDefault(); previousSlide(); }
            });
        }
    }

    /* =========================
       ELEMENTS
    ========================= */
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    const mobileSearchOverlay = document.getElementById('mobileSearchOverlay');
    const mobileUserOverlay = document.getElementById('mobileUserOverlay');

    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileSearchToggle = document.getElementById('mobileSearchToggle');
    const mobileUserToggle = document.getElementById('mobileUserToggle');

    const mobileMenuClose = document.getElementById('mobileMenuClose');
    const mobileSearchClose = document.getElementById('mobileSearchClose');
    const mobileUserClose = document.getElementById('mobileUserClose');

    const searchToggle = document.getElementById('searchToggle');
    const searchToggleMobile = document.getElementById('searchToggleMobile');
    const searchFormContainer = document.querySelector('.search-form-container');

    const header = document.querySelector('header.site-header');
    const backToTop = document.getElementById('backToTop');
    let lastOverlayToggle = null;

    /* =========================
       OVERLAY SYSTEM
    ========================= */
    function closeAllOverlays() {
        [mobileMenuOverlay, mobileSearchOverlay, mobileUserOverlay].forEach(o => {
            if (!o) return;
            o.classList.remove('active');
            o.setAttribute('aria-hidden', 'true');
            // remove any trapped focus handler
            if (o._overlayKeyHandler) {
                o.removeEventListener('keydown', o._overlayKeyHandler);
                try { delete o._overlayKeyHandler; } catch (e) { o._overlayKeyHandler = null; }
            }
        });
        [mobileMenuToggle, mobileSearchToggle, mobileUserToggle].forEach(btn => btn?.setAttribute('aria-expanded', 'false'));
        document.body.style.overflow = '';
        if ( lastOverlayToggle && typeof lastOverlayToggle.focus === 'function' ) {
            lastOverlayToggle.focus();
        }
        lastOverlayToggle = null;
    }

    function openOverlay(overlay, toggleBtn) {
        if (!overlay) return;
        closeAllOverlays();
        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
        toggleBtn?.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        lastOverlayToggle = toggleBtn || null;

        // Focus first interactive element inside the overlay
        const focusEl = overlay.querySelector('button, [href], input, select, textarea');
        if (focusEl) focusEl.focus();

        // Setup simple focus-trap + Escape handler scoped to this overlay
        const focusable = Array.from(overlay.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')).filter(el => !el.hasAttribute('disabled'));
        const first = focusable.length ? focusable[0] : null;
        const last = focusable.length ? focusable[focusable.length - 1] : null;

        overlay._overlayKeyHandler = function(e) {
            if ( e.key === 'Escape' ) {
                e.preventDefault();
                closeAllOverlays();
                return;
            }
            if ( e.key === 'Tab' && focusable.length ) {
                if ( e.shiftKey ) {
                    if ( document.activeElement === first ) {
                        e.preventDefault();
                        last.focus();
                    }
                } else {
                    if ( document.activeElement === last ) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            }
        };
        overlay.addEventListener('keydown', overlay._overlayKeyHandler);
    }

    mobileMenuToggle?.addEventListener('click', () => openOverlay(mobileMenuOverlay, mobileMenuToggle));
    mobileSearchToggle?.addEventListener('click', () => openOverlay(mobileSearchOverlay, mobileSearchToggle));
    mobileUserToggle?.addEventListener('click', () => openOverlay(mobileUserOverlay, mobileUserToggle));

    mobileMenuClose?.addEventListener('click', closeAllOverlays);
    mobileSearchClose?.addEventListener('click', closeAllOverlays);
    mobileUserClose?.addEventListener('click', closeAllOverlays);

    [mobileMenuOverlay, mobileSearchOverlay, mobileUserOverlay].forEach(overlay => {
        overlay?.addEventListener('click', (e) => {
            if (e.target === overlay) closeAllOverlays();
        });
    });

    /* =========================
       SEARCH TOGGLE
    ========================= */
    if (searchToggle) {
        searchToggle.addEventListener('click', () => {
            const isOpen = searchFormContainer?.classList.toggle('active');
            searchFormContainer?.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
            searchToggle?.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) searchFormContainer.querySelector('input[type="search"]')?.focus();
        });
    }
    searchToggleMobile?.addEventListener('click', () => {
        const isOpen = searchFormContainer?.classList.toggle('active');
        searchFormContainer?.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        searchToggleMobile?.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (isOpen) searchFormContainer.querySelector('input[type="search"]')?.focus();
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-form-container') && !e.target.closest('#searchToggle') && !e.target.closest('#searchToggleMobile')) {
            searchFormContainer?.classList.remove('active');
            searchFormContainer?.setAttribute('aria-hidden', 'true');
            searchToggle?.setAttribute('aria-expanded', 'false');
            searchToggleMobile?.setAttribute('aria-expanded', 'false');
        }
    });

    /* =========================
       SCROLL (OPTIMIZED)
    ========================= */
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                if (scrollTop > 100) header?.classList.add('scrolled'); else header?.classList.remove('scrolled');
                if (scrollTop > 300) backToTop?.classList.add('show'); else backToTop?.classList.remove('show');
                ticking = false;
            });
            ticking = true;
        }
    });

    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* =========================
       MODAL (optional)
    ========================= */
    const loginBtn = document.getElementById('loginBtn');
    const modal = document.getElementById('loginModal');
    const closeModal = document.querySelector('.close-modal');

    loginBtn?.addEventListener('click', () => {
        if (modal) {
            modal.style.display = 'block';
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
    });

    closeModal?.addEventListener('click', () => {
        if (modal) {
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    });

    window.addEventListener('click', (e) => {
        if (modal && e.target === modal) {
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    });

    /* =========================
       AJAX CATEGORY POSTS
    ========================= */
    const tabButtons = Array.from(document.querySelectorAll('.tab-btn'));
    const tabContent = document.getElementById('tab-content');

    const stripHTML = (html) => {
        const div = document.createElement('div');
        div.innerHTML = html || '';
        return div.textContent || div.innerText || '';
    };

    function clearElement(el) { while (el && el.firstChild) el.removeChild(el.firstChild); }

    function createPostCard(post) {
        const media = post._embedded && post._embedded['wp:featuredmedia'] ? post._embedded['wp:featuredmedia'][0] : null;
        const src = media && media.source_url ? media.source_url : '';

        const article = document.createElement('article');
        article.className = 'card';
        if (post.id) article.id = 'post-' + post.id;

        if (src) {
            const aImg = document.createElement('a');
            aImg.href = post.link || '#';
            const img = document.createElement('img');
            img.src = src;
            img.loading = 'lazy';
            img.alt = media?.alt_text || stripHTML(post.title?.rendered || '');
            aImg.appendChild(img);
            article.appendChild(aImg);
        }

        const cardBody = document.createElement('div');
        cardBody.className = 'card-body';

        const h3 = document.createElement('h3');
        const a = document.createElement('a');
        a.href = post.link || '#';
        a.textContent = stripHTML(post.title?.rendered || '');
        h3.appendChild(a);

        const p = document.createElement('p');
        const text = stripHTML(post.excerpt?.rendered || post.content?.rendered || '');
        p.textContent = text.split(/\s+/).slice(0, 20).join(' ') + (text.length ? '…' : '');

        cardBody.appendChild(h3);
        cardBody.appendChild(p);
        article.appendChild(cardBody);
        return article;
    }

    function renderPosts(posts, container = tabContent, append = false) {
        if (!container) return;
        if (!append) clearElement(container);
        if (!posts || !posts.length) {
            const p = document.createElement('p');
            p.textContent = theme_ajax?.no_posts_text || 'No posts found.';
            container.appendChild(p);
            return;
        }
        posts.forEach(post => container.appendChild(createPostCard(post)));
    }

    function loadCategoryPosts(button) {
        if (!button) return;
        tabButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        if (!tabContent) return;
        clearElement(tabContent);
        const loading = document.createElement('p');
        loading.textContent = theme_ajax?.loading_text || 'Loading...';
        tabContent.appendChild(loading);
        tabContent.setAttribute('aria-busy', 'true');

        const category = button.dataset.cat;
        fetch(`/wp-json/wp/v2/posts?categories=${encodeURIComponent(category)}&_embed&per_page=6`)
            .then(res => { if (!res.ok) throw new Error('Network'); return res.json(); })
            .then(posts => renderPosts(posts))
            .catch(() => {
                clearElement(tabContent);
                const err = document.createElement('p'); err.textContent = theme_ajax?.error_text || 'Error loading posts.';
                tabContent.appendChild(err);
            })
            .finally(() => tabContent.setAttribute('aria-busy', 'false'));
    }

    if (tabButtons.length) {
        loadCategoryPosts(tabButtons[0]);
        tabButtons.forEach(btn => btn.addEventListener('click', () => loadCategoryPosts(btn)));
    }

    /* =========================
       LOAD MORE (REST API)
    ========================= */
    const postContainer = document.getElementById('post-container');
    const loadMoreButton = document.getElementById('loadMore');

    let page = parseInt(loadMoreButton?.dataset.page || 2, 10);
    let loadingMore = false;
    let scrollTimeout;

    function loadMorePosts() {
        if (loadingMore || !loadMoreButton) return;
        loadingMore = true;
        loadMoreButton.disabled = true;
        loadMoreButton.textContent = theme_ajax?.loading_text || 'Loading...';

        fetch(`/wp-json/wp/v2/posts?per_page=6&page=${page}&_embed`)
            .then(res => {
                if (res.status === 400 || res.status === 404) return [];
                if (!res.ok) throw new Error('Network');
                return res.json();
            })
            .then(posts => {
                if (!posts || !posts.length) {
                    loadMoreButton.textContent = theme_ajax?.no_more_text || 'No more posts';
                    loadMoreButton.disabled = true;
                    return;
                }
                renderPosts(posts, postContainer, true);
                page++;
                loadMoreButton.textContent = theme_ajax?.load_more_text || 'Load More';
                loadMoreButton.disabled = false;
            })
            .catch(() => {
                loadMoreButton.textContent = theme_ajax?.error_text || 'Error';
                loadMoreButton.disabled = false;
            })
            .finally(() => { loadingMore = false; });
    }

    loadMoreButton?.addEventListener('click', loadMorePosts);

    window.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 200;
            if (nearBottom) loadMorePosts();
        }, 200);
    });

    /* =========================
       BREAKING NEWS TICKER (AUTO SCROLL)
    ========================= */
    (function initBreakingTicker(){
        const containers = document.querySelectorAll('.breaking-scroll');
        if (!containers.length) return;
        containers.forEach(container => {
            if (container.dataset.tickerInited) return;
            container.dataset.tickerInited = '1';
            container.setAttribute('role', 'region');
            container.setAttribute('aria-label', container.getAttribute('aria-label') || 'Breaking news updates');

            let track = container.querySelector('.breaking-track');
            if (!track) {
                track = document.createElement('div');
                track.className = 'breaking-track';
                while (container.firstElementChild) {
                    track.appendChild(container.firstElementChild);
                }
                container.appendChild(track);
            }

            // duplicate track content for seamless loop
            const clone = track.cloneNode(true);
            clone.className = 'breaking-track clone';
            container.appendChild(clone);

            container.style.overflow = 'hidden';
            container.style.whiteSpace = 'nowrap';
            track.style.display = 'inline-flex';
            track.style.alignItems = 'center';
            track.style.gap = '16px';
            clone.style.display = 'inline-flex';
            clone.style.alignItems = 'center';
            clone.style.gap = '16px';

            let speed = parseFloat(container.dataset.tickerSpeed || '40'); // px per second
            let pos = 0;
            let last = null;
            let running = true;

            function step(ts) {
                if (!last) last = ts;
                const dt = (ts - last) / 1000;
                last = ts;
                if (running) {
                    pos += speed * dt;
                    if (pos >= track.scrollWidth) pos = pos - track.scrollWidth;
                    container.scrollLeft = pos;
                }
                requestAnimationFrame(step);
            }

            // start animation
            requestAnimationFrame(step);

            container.addEventListener('mouseenter', () => running = false);
            container.addEventListener('mouseleave', () => running = true);
            container.addEventListener('focusin', () => running = false);
            container.addEventListener('focusout', () => running = true);

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                running = false;
            }
        });
    })();

});
