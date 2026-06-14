(function () {
    'use strict';

    // 1. Sticky nav — add 'scrolled' class past 80px
    var nav = document.getElementById('archer-nav');
    if (nav) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 80) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }, { passive: true });
    }

    // 2. Mobile menu toggle
    var hamburger  = document.getElementById('nav-hamburger');
    var mobileMenu = document.getElementById('mobile-menu');

    function closeMobileMenu() {
        if (!mobileMenu || !hamburger) return;
        mobileMenu.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
        var spans = hamburger.querySelectorAll('span');
        spans[0].style.transform = '';
        spans[1].style.opacity   = '';
        spans[2].style.transform = '';
    }

    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', function () {
            var isOpen = mobileMenu.classList.toggle('open');
            hamburger.setAttribute('aria-expanded', String(isOpen));
            var spans = hamburger.querySelectorAll('span');
            if (isOpen) {
                spans[0].style.transform = 'translateY(7px) rotate(45deg)';
                spans[1].style.opacity   = '0';
                spans[2].style.transform = 'translateY(-7px) rotate(-45deg)';
            } else {
                closeMobileMenu();
            }
        });

        // Close when a link inside the mobile menu is clicked
        mobileMenu.addEventListener('click', function (e) {
            if (e.target.tagName === 'A') {
                closeMobileMenu();
            }
        });

        // Close on outside click
        document.addEventListener('click', function (e) {
            if (nav && !nav.contains(e.target)) {
                closeMobileMenu();
            }
        });
    }

    // 3. Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var selector = this.getAttribute('href');
            if (selector === '#') return;
            var target = document.querySelector(selector);
            if (target) {
                e.preventDefault();
                var navHeight = nav ? nav.offsetHeight : 72;
                var targetPosition = target.getBoundingClientRect().top + window.scrollY - navHeight;
                window.scrollTo({ top: targetPosition, behavior: 'smooth' });
                closeMobileMenu();
            }
        });
    });

    // 5. Form success message auto-hide
    if (window.location.search.indexOf('enviado=1') !== -1) {
        var banner = document.getElementById('success-banner');
        if (banner) {
            banner.style.display = 'flex';
            setTimeout(function () {
                banner.style.transition = 'opacity 0.5s ease';
                banner.style.opacity    = '0';
                setTimeout(function () { banner.style.display = 'none'; }, 500);
            }, 6000);
        }
    }

    // 6. Intersection Observer for fade-in sections
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(function (el) {
            observer.observe(el);
        });
    } else {
        // Fallback: show all immediately
        document.querySelectorAll('.fade-in').forEach(function (el) {
            el.classList.add('visible');
        });
    }

}());
