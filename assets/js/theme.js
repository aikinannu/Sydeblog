document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    let activeSlide = 0;
    let slideTimer;

    function showSlide(index) {
        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle('active', slideIndex === index);
        });
    }

    function nextSlide() {
        activeSlide = (activeSlide + 1) % slides.length;
        showSlide(activeSlide);
    }

    if (slides.length) {
        showSlide(activeSlide);
        slideTimer = setInterval(nextSlide, 6000);

        const hero = document.querySelector('.hero-carousel');
        hero?.addEventListener('mouseenter', () => clearInterval(slideTimer));
        hero?.addEventListener('mouseleave', () => {
            slideTimer = setInterval(nextSlide, 6000);
        });
    }

    const menuToggle = document.getElementById('menuToggle');
    const primaryMenu = document.getElementById('primaryMenu');
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    const mobileMenuClose = document.getElementById('mobileMenuClose');
    const mobileLoginBtn = document.getElementById('mobileLoginBtn');
    const searchToggle = document.getElementById('searchToggle');
    const searchFormContainer = document.querySelector('.search-form-container');
    const searchToggleMobile = document.getElementById('searchToggleMobile');

    // New mobile header elements
    const mobileSearchToggle = document.getElementById('mobileSearchToggle');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileUserToggle = document.getElementById('mobileUserToggle');
    const mobileSearchOverlay = document.getElementById('mobileSearchOverlay');
    const mobileUserOverlay = document.getElementById('mobileUserOverlay');
    const mobileSearchClose = document.getElementById('mobileSearchClose');
    const mobileUserClose = document.getElementById('mobileUserClose');

    // Mobile menu toggle (old system - keeping for compatibility)
    menuToggle?.addEventListener('click', () => {
        if (!mobileMenuOverlay) return;
        mobileMenuOverlay.classList.toggle('active');
        const isActive = mobileMenuOverlay.classList.contains('active');
        const expanded = isActive ? 'true' : 'false';
        menuToggle?.setAttribute('aria-expanded', expanded);
        mobileMenuOverlay.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        document.body.style.overflow = isActive ? 'hidden' : '';
    });

    // New mobile menu toggle (ARIA + body-scroll handling)
    mobileMenuToggle?.addEventListener('click', () => {
        if (!mobileMenuOverlay) return;
        mobileMenuOverlay.classList.toggle('active');
        const isActive = mobileMenuOverlay.classList.contains('active');
        mobileMenuToggle?.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        mobileMenuOverlay.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        document.body.style.overflow = isActive ? 'hidden' : '';
    });

    // Mobile search toggle (ARIA)
    mobileSearchToggle?.addEventListener('click', () => {
        if (!mobileSearchOverlay) return;
        mobileSearchOverlay.classList.toggle('active');
        const isActive = mobileSearchOverlay.classList.contains('active');
        mobileSearchToggle?.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        mobileSearchOverlay.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        document.body.style.overflow = isActive ? 'hidden' : '';
    });

    // Mobile user toggle (ARIA)
    mobileUserToggle?.addEventListener('click', () => {
        if (!mobileUserOverlay) return;
        mobileUserOverlay.classList.toggle('active');
        const isActive = mobileUserOverlay.classList.contains('active');
        mobileUserToggle?.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        mobileUserOverlay.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        document.body.style.overflow = isActive ? 'hidden' : '';
    });

    // Close mobile overlays (ensure ARIA states updated)
    mobileMenuClose?.addEventListener('click', () => {
        mobileMenuOverlay?.classList.remove('active');
        menuToggle?.setAttribute('aria-expanded', 'false');
        mobileMenuToggle?.setAttribute('aria-expanded', 'false');
        mobileMenuOverlay?.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    });

    mobileSearchClose?.addEventListener('click', () => {
        mobileSearchOverlay?.classList.remove('active');
        mobileSearchToggle?.setAttribute('aria-expanded', 'false');
        mobileSearchOverlay?.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    });

    mobileUserClose?.addEventListener('click', () => {
        mobileUserOverlay?.classList.remove('active');
        mobileUserToggle?.setAttribute('aria-expanded', 'false');
        mobileUserOverlay?.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    });

    // Close mobile overlays when clicking outside (update ARIA)
    [mobileMenuOverlay, mobileSearchOverlay, mobileUserOverlay].forEach(overlay => {
        overlay?.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('active');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                menuToggle?.setAttribute('aria-expanded', 'false');
                mobileMenuToggle?.setAttribute('aria-expanded', 'false');
                mobileSearchToggle?.setAttribute('aria-expanded', 'false');
                mobileUserToggle?.setAttribute('aria-expanded', 'false');
            }
        });
    });

    // Close mobile menu when clicking menu items (update ARIA)
    const mobileMenuItems = document.querySelectorAll('.mobile-menu-items a, .mobile-pages a');
    mobileMenuItems.forEach(item => {
        item.addEventListener('click', () => {
            mobileMenuOverlay?.classList.remove('active');
            mobileMenuOverlay?.setAttribute('aria-hidden', 'true');
            menuToggle?.setAttribute('aria-expanded', 'false');
            mobileMenuToggle?.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        });
    });

    // Mobile login button
    mobileLoginBtn?.addEventListener('click', () => {
        mobileMenuOverlay?.classList.remove('active');
        menuToggle?.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        // Trigger login modal
        const loginBtn = document.getElementById('loginBtn');
        if (loginBtn) {
            loginBtn.click();
        }
    });

    // Search toggle for desktop
    searchToggle?.addEventListener('click', () => {
        searchFormContainer?.classList.toggle('active');
    });

    // Search toggle for mobile
    searchToggleMobile?.addEventListener('click', () => {
        searchFormContainer?.classList.toggle('active');
    });

    // Close search when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-bar')) {
            searchFormContainer?.classList.remove('active');
        }
    });

    // Header scroll effect
    const header = document.querySelector('header.site-header');
    let lastScrollTop = 0;

    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        if (scrollTop > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        lastScrollTop = scrollTop;
    });

    // Modal functionality
    const loginBtn = document.getElementById('loginBtn');
    const modal = document.getElementById('loginModal');
    const closeModal = document.querySelector('.close-modal');
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabContents = document.querySelectorAll('.tab-content');

    loginBtn?.addEventListener('click', () => {
        if (!modal) return;
        modal.style.display = 'block';
        modal.setAttribute('aria-hidden', 'false');
    });

    closeModal?.addEventListener('click', () => {
        if (!modal) return;
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
    });

    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
        }
    });

    tabLinks.forEach(link => {
        link.addEventListener('click', () => {
            tabLinks.forEach(l => l.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            link.classList.add('active');
            document.getElementById(link.dataset.tab + '-tab').classList.add('active');
        });
    });

    // Sign up buttons open modal and switch to signup tab
    const signupBtn = document.getElementById('signupBtn');
    const mobileSignupBtn = document.getElementById('mobileSignupBtn');

    function openModalToSignup() {
        if (!modal) return;
        modal.style.display = 'block';
        modal.setAttribute('aria-hidden', 'false');
        // switch to signup tab
        tabLinks.forEach(l => l.classList.remove('active'));
        tabContents.forEach(c => c.classList.remove('active'));
        const signupLink = Array.from(tabLinks).find(l => l.dataset.tab === 'signup');
        if (signupLink) {
            signupLink.classList.add('active');
            document.getElementById('signup-tab').classList.add('active');
        }
    }

    signupBtn?.addEventListener('click', openModalToSignup);
    mobileSignupBtn?.addEventListener('click', openModalToSignup);

    // Signup form
    const signupForm = document.getElementById('signupForm');
    signupForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(signupForm);
        formData.append('action', 'signup');
        formData.append('nonce', theme_ajax.signup_nonce);

        fetch(theme_ajax.ajax_url, {
            method: 'POST',
            body: formData,
        })
        .then(response => response.text())
        .then(data => {
            alert(data);
            if (data === 'Registration successful') {
                modal.style.display = 'none';
            }
        })
        .catch(() => alert('Error during registration'));
    });

    // Back to top
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    const tabButtons = Array.from(document.querySelectorAll('.tab-btn'));
    const tabContent = document.getElementById('tab-content');

    function renderPosts(posts) {
        if (!tabContent) return;
        if (!posts.length) {
            tabContent.innerHTML = '<p class="empty-state">No posts found.</p>';
            return;
        }
        tabContent.innerHTML = posts.map(post => {
            const image = post._embedded && post._embedded['wp:featuredmedia'] && post._embedded['wp:featuredmedia'][0]?.source_url
                ? `<img src="${post._embedded['wp:featuredmedia'][0].source_url}" alt="${post.title.rendered}">`
                : '';
            return `
                <article class="card fade-in">
                    ${image}
                    <div class="card-body">
                        <h3><a href="${post.link}">${post.title.rendered}</a></h3>
                    </div>
                </article>
            `;
        }).join('');
    }

    function loadCategoryPosts(button) {
        if (!button || !tabContent) return;
        tabButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        tabContent.innerHTML = '<div class="skeleton"></div><div class="skeleton"></div><div class="skeleton"></div>';

        fetch(`/wp-json/wp/v2/posts?categories=${button.dataset.cat}&_embed&per_page=6`)
            .then(response => response.json())
            .then(renderPosts)
            .catch(() => {
                tabContent.innerHTML = '<p class="empty-state">Error loading posts.</p>';
            });
    }

    if (tabButtons.length) {
        loadCategoryPosts(tabButtons[0]);
        tabButtons.forEach(button => button.addEventListener('click', () => loadCategoryPosts(button)));
    }

    const postContainer = document.getElementById('post-container');
    const loadMoreButton = document.getElementById('loadMore');
    let page = parseInt(loadMoreButton?.dataset.page || 2, 10);
    let loading = false;

    function loadMorePosts() {
        if (!postContainer || !loadMoreButton || loading || loadMoreButton.disabled) return;
        loading = true;
        loadMoreButton.textContent = 'Loading...';

        const body = new URLSearchParams();
        body.append('action', 'load_more');
        body.append('page', page);
        body.append('nonce', theme_ajax.nonce);

        fetch(theme_ajax.ajax_url, {
            method: 'POST',
            body: body.toString(),
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        })
            .then(response => response.text())
            .then(html => {
                if (!html.trim()) {
                    loadMoreButton.textContent = 'No more posts';
                    loadMoreButton.disabled = true;
                    return;
                }
                postContainer.insertAdjacentHTML('beforeend', html);
                page += 1;
                loadMoreButton.textContent = 'Load More';
            })
            .catch(() => {
                loadMoreButton.textContent = 'Error loading posts';
            })
            .finally(() => {
                loading = false;
            });
    }

    loadMoreButton?.addEventListener('click', loadMorePosts);
    window.addEventListener('scroll', () => {
        if (!postContainer || !loadMoreButton || loadMoreButton.disabled) return;
        const nearBottom = window.scrollY + window.innerHeight >= document.body.offsetHeight - 240;
        if (nearBottom) {
            loadMorePosts();
        }
    });

    /* Primary menu: keyboard navigation and scroll indicators */
    (function() {
        const primaryNav = document.querySelector('.primary-nav');
        const primaryMenu = primaryNav?.querySelector('.primary-menu');
        const wrapper = primaryNav?.closest('.primary-menu-wrapper') || primaryNav?.parentElement;

        if (!primaryMenu || !wrapper) return;

        function updateMenuIndicators() {
            const showLeft = primaryMenu.scrollLeft > 8;
            const showRight = primaryMenu.scrollLeft + primaryMenu.clientWidth < primaryMenu.scrollWidth - 8;
            wrapper.classList.toggle('has-scroll-left', showLeft);
            wrapper.classList.toggle('has-scroll-right', showRight);
        }

        // Initial check
        updateMenuIndicators();

        primaryMenu.addEventListener('scroll', updateMenuIndicators);
        window.addEventListener('resize', updateMenuIndicators);

        // Keyboard navigation: left/right/home/end while inside the menu
        primaryMenu.addEventListener('keydown', (e) => {
            const focusable = Array.from(primaryMenu.querySelectorAll('a'));
            if (!focusable.length) return;
            const idx = focusable.indexOf(document.activeElement);

            if (e.key === 'ArrowRight') {
                e.preventDefault();
                const next = focusable[Math.min(focusable.length - 1, Math.max(0, idx + 1))] || focusable[0];
                next.focus();
                next.scrollIntoView({ behavior: 'smooth', inline: 'center' });
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                const prev = focusable[Math.max(0, idx - 1)] || focusable[focusable.length - 1];
                prev.focus();
                prev.scrollIntoView({ behavior: 'smooth', inline: 'center' });
            } else if (e.key === 'Home') {
                e.preventDefault();
                focusable[0].focus();
                focusable[0].scrollIntoView({ behavior: 'smooth', inline: 'start' });
            } else if (e.key === 'End') {
                e.preventDefault();
                focusable[focusable.length - 1].focus();
                focusable[focusable.length - 1].scrollIntoView({ behavior: 'smooth', inline: 'end' });
            }
        });

        // ensure anchors are keyboard-focusable inside the scroll container
        primaryMenu.querySelectorAll('a').forEach(a => a.setAttribute('tabindex', '0'));
    })();

    // Micro-interactions: card tilt + subtle parallax for hero overlay
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReducedMotion && !('ontouchstart' in window)) {
        // Card tilt interaction
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.style.willChange = 'transform';
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const px = (x / rect.width) - 0.5;
                const py = (y / rect.height) - 0.5;
                const rotateY = (px * 8).toFixed(2);
                const rotateX = (-py * 6).toFixed(2);
                card.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
                card.style.boxShadow = '0 30px 60px rgba(0,0,0,0.12)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                card.style.boxShadow = '';
                card.style.transition = 'transform 0.45s ease, box-shadow 0.45s ease';
                setTimeout(() => { card.style.transition = ''; }, 480);
            });
            // keyboard focus support
            card.addEventListener('focusin', () => {
                card.style.transform = 'translateY(-8px)';
                card.style.boxShadow = '0 20px 40px rgba(0,0,0,0.08)';
            });
            card.addEventListener('focusout', () => {
                card.style.transform = '';
                card.style.boxShadow = '';
            });
        });

        // Subtle hero overlay parallax
        const heroCarousel = document.querySelector('.hero-carousel');
        if (heroCarousel) {
            heroCarousel.addEventListener('mousemove', (e) => {
                const rect = heroCarousel.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width - 0.5;
                const py = (e.clientY - rect.top) / rect.height - 0.5;
                const overlay = heroCarousel.querySelector('.hero-overlay');
                if (overlay) {
                    overlay.style.transform = `translate(${px * 6}px, ${py * 6}px)`;
                }
            });
            heroCarousel.addEventListener('mouseleave', () => {
                const overlay = heroCarousel.querySelector('.hero-overlay');
                if (overlay) overlay.style.transform = '';
            });
        }
    }
});