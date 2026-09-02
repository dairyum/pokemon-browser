/**
 * Pokémon Legion - Seamless SPA Navigation Engine (Turbo / Pjax)
 * Eliminates full-page reloads, white flickers, and keeps game flow ultra-smooth.
 */
(function() {
    'use strict';

    // In-memory HTML cache for instantaneous hover-prefetched navigation
    const pageCache = new Map();
    const CACHE_MAX = 20;
    const CACHE_TTL_MS = 30000; // 30 seconds

    let currentAbortController = null;
    let prefetchTimeout = null;

    // -------------------------------------------------------------
    // 1. Progress Bar Controller (YouTube / GitHub style top loader)
    // -------------------------------------------------------------
    const ProgressBar = {
        bar: null,
        timer: null,

        init() {
            if (!this.bar) {
                this.bar = document.getElementById('spa-progress-bar');
                if (!this.bar) {
                    this.bar = document.createElement('div');
                    this.bar.id = 'spa-progress-bar';
                    document.body.prepend(this.bar);
                }
            }
        },

        start() {
            this.init();
            clearInterval(this.timer);
            this.bar.style.transition = 'width 0.2s ease, opacity 0.2s ease';
            this.bar.style.opacity = '1';
            this.bar.style.width = '20%';

            let current = 20;
            this.timer = setInterval(() => {
                if (current < 85) {
                    current += Math.random() * 12;
                    this.bar.style.width = current + '%';
                }
            }, 120);
        },

        done() {
            if (!this.bar) return;
            clearInterval(this.timer);
            this.bar.style.width = '100%';
            setTimeout(() => {
                this.bar.style.opacity = '0';
                setTimeout(() => {
                    this.bar.style.width = '0%';
                }, 250);
            }, 150);
        }
    };

    // -------------------------------------------------------------
    // 2. Navigation Validator (Check if link is eligible for SPA)
    // -------------------------------------------------------------
    function isEligibleLink(anchor) {
        if (!anchor || anchor.tagName !== 'A') return false;
        if (!anchor.href) return false;

        // Ignore modified clicks (Ctrl, Cmd, Shift, Alt, middle-click)
        if (anchor.target && anchor.target !== '_self') return false;
        if (anchor.hasAttribute('download')) return false;
        if (anchor.hasAttribute('data-no-spa') || anchor.classList.contains('no-spa')) return false;

        const href = anchor.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) {
            return false;
        }

        // Must be same origin
        try {
            const url = new URL(anchor.href, window.location.origin);
            if (url.origin !== window.location.origin) return false;

            // Never SPA logout to cleanly clear sessions
            if (url.pathname.includes('logout.php') || url.pathname.includes('banned.php')) return false;

            return true;
        } catch (e) {
            return false;
        }
    }

    // -------------------------------------------------------------
    // 3. Dynamic Script Runner (Execute scripts in swapped content)
    // -------------------------------------------------------------
    function executeDynamicScripts(container) {
        if (!container) return;
        const scripts = container.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => {
                newScript.setAttribute(attr.name, attr.value);
            });
            newScript.textContent = oldScript.textContent;

            // Replace script to force browser execution in global scope
            oldScript.parentNode.replaceChild(newScript, oldScript);
        });
    }

    // -------------------------------------------------------------
    // 4. Update Navigation Active States in Sidebars
    // -------------------------------------------------------------
    function updateActiveNavLinks(targetUrl) {
        const urlObj = new URL(targetUrl, window.location.origin);
        const targetPath = urlObj.pathname.split('/').pop();
        const targetSearch = urlObj.search;
        const fullTarget = targetPath + targetSearch;

        const navLinks = document.querySelectorAll('.nav-links a');
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (!href) return;

            const isMatch = (href === fullTarget || href === targetPath);
            if (isMatch) {
                link.classList.add('active');
                if (link.parentElement && link.parentElement.tagName === 'LI') {
                    link.parentElement.classList.add('active');
                }
            } else {
                link.classList.remove('active');
                if (link.parentElement && link.parentElement.tagName === 'LI') {
                    link.parentElement.classList.remove('active');
                }
            }
        });
    }

    // -------------------------------------------------------------
    // 5. DOM Swapping Core Engine
    // -------------------------------------------------------------
    function swapDOM(doc, url) {
        // 1. Update Page Title
        if (doc.title) {
            document.title = doc.title;
        }

        // 2. Swap Main Content
        const currentMain = document.querySelector('main.content') || document.getElementById('main-content-region');
        const newMain = doc.querySelector('main.content') || doc.getElementById('main-content-region');

        if (currentMain && newMain) {
            // Smooth transition animation
            currentMain.classList.remove('spa-transition-fade');
            void currentMain.offsetWidth; // Trigger DOM reflow
            currentMain.innerHTML = newMain.innerHTML;
            currentMain.classList.add('spa-transition-fade');

            // Re-execute scripts embedded in the loaded page
            executeDynamicScripts(currentMain);
        }

        // 3. Synchronize Party Pokémon HUD (HP, levels, party composition)
        const currentParty = document.querySelector('.party-bar-container') || document.getElementById('global-party-hud');
        const newParty = doc.querySelector('.party-bar-container') || doc.getElementById('global-party-hud');
        if (currentParty && newParty) {
            currentParty.innerHTML = newParty.innerHTML;
        }

        // 4. Synchronize Trainer Stats & Finances in Right Sidebar
        const currentTrainerCard = document.querySelector('.trainer-card-widget') || document.getElementById('trainer-card-hud');
        const newTrainerCard = doc.querySelector('.trainer-card-widget') || doc.getElementById('trainer-card-hud');
        if (currentTrainerCard && newTrainerCard) {
            currentTrainerCard.innerHTML = newTrainerCard.innerHTML;
        }

        // 5. Synchronize Topbar Quick Stats (Money, Coins, Time)
        const currentTopbarRight = document.querySelector('.topbar-right');
        const newTopbarRight = doc.querySelector('.topbar-right');
        if (currentTopbarRight && newTopbarRight) {
            currentTopbarRight.innerHTML = newTopbarRight.innerHTML;
        }

        // 6. Update Active Navigation Link in Sidebar
        updateActiveNavLinks(url);

        // 7. Scroll Content to Top Smoothly
        window.scrollTo({ top: 0, behavior: 'instant' });

        // 8. Dispatch custom event and DOM events so loaded scripts execute listeners
        document.dispatchEvent(new CustomEvent('spa:navigated', { detail: { url } }));
        document.dispatchEvent(new Event('DOMContentLoaded'));
        window.dispatchEvent(new Event('load'));
    }

    // -------------------------------------------------------------
    // 6. Navigate to URL via Fetch & DOMParser
    // -------------------------------------------------------------
    async function navigateTo(url, pushHistory = true) {
        const fullUrl = new URL(url, window.location.origin).href;

        // If same URL and hash only, let browser handle anchor scroll
        if (fullUrl === window.location.href) return;

        // Cancel previous request if in progress
        if (currentAbortController) {
            currentAbortController.abort();
        }
        currentAbortController = new AbortController();

        ProgressBar.start();

        // Check in-memory cache
        const cached = pageCache.get(fullUrl);
        if (cached && (Date.now() - cached.timestamp < CACHE_TTL_MS)) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(cached.html, 'text/html');
            swapDOM(doc, fullUrl);
            if (pushHistory) {
                history.pushState({ url: fullUrl }, '', fullUrl);
            }
            ProgressBar.done();
            return;
        }

        try {
            const response = await fetch(fullUrl, {
                signal: currentAbortController.signal,
                headers: {
                    'X-Requested-With': 'SPA-Router'
                }
            });

            if (!response.ok) {
                // Fallback to traditional navigation if HTTP error
                window.location.href = fullUrl;
                return;
            }

            const html = await response.text();

            // Store in cache
            if (pageCache.size >= CACHE_MAX) {
                const oldestKey = pageCache.keys().next().value;
                pageCache.delete(oldestKey);
            }
            pageCache.set(fullUrl, { html, timestamp: Date.now() });

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            swapDOM(doc, fullUrl);

            if (pushHistory) {
                history.pushState({ url: fullUrl }, '', fullUrl);
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('[SPA Router] Navigation error, falling back to full load:', err);
                window.location.href = fullUrl;
            }
        } finally {
            ProgressBar.done();
        }
    }

    // -------------------------------------------------------------
    // 7. Hover Prefetching (Sub-20ms instant perceived loading)
    // -------------------------------------------------------------
    function prefetch(url) {
        const fullUrl = new URL(url, window.location.origin).href;
        if (pageCache.has(fullUrl)) return;

        fetch(fullUrl, {
            headers: { 'X-Requested-With': 'SPA-Prefetch' }
        })
        .then(res => res.ok ? res.text() : null)
        .then(html => {
            if (html) {
                pageCache.set(fullUrl, { html, timestamp: Date.now() });
            }
        })
        .catch(() => {});
    }

    // -------------------------------------------------------------
    // 8. Event Listeners (Clicks, Forms, Popstate, Hover)
    // -------------------------------------------------------------
    function attachListeners() {
        // Intercept Link Clicks
        document.addEventListener('click', function(e) {
            if (e.defaultPrevented || e.button !== 0) return;
            const anchor = e.target.closest('a');
            if (isEligibleLink(anchor)) {
                e.preventDefault();
                navigateTo(anchor.href);
            }
        });

        // Hover Prefetch (Debounced by 60ms to avoid unnecessary network spam)
        document.addEventListener('mouseover', function(e) {
            const anchor = e.target.closest('a');
            if (isEligibleLink(anchor)) {
                clearTimeout(prefetchTimeout);
                prefetchTimeout = setTimeout(() => {
                    prefetch(anchor.href);
                }, 60);
            }
        });

        document.addEventListener('mouseout', function(e) {
            clearTimeout(prefetchTimeout);
        });

        // Intercept GET & standard in-game POST Forms
        document.addEventListener('submit', async function(e) {
            const form = e.target;
            if (!form || form.hasAttribute('data-no-spa') || form.classList.contains('no-spa')) return;

            // Do not intercept multipart uploads or external actions
            if (form.enctype === 'multipart/form-data') return;

            const action = form.getAttribute('action') || window.location.href;
            const formUrl = new URL(action, window.location.origin);
            if (formUrl.origin !== window.location.origin) return;

            // Let battle AJAX script handle its own submission
            if (form.id === 'battle-form') return;

            e.preventDefault();
            ProgressBar.start();

            try {
                const method = (form.method || 'GET').toUpperCase();
                let fetchUrl = formUrl.href;
                let fetchOptions = {
                    method: method,
                    headers: { 'X-Requested-With': 'SPA-Router' }
                };

                const formData = (e.submitter) ? new FormData(form, e.submitter) : new FormData(form);
                if (e.submitter && e.submitter.name && !formData.has(e.submitter.name)) {
                    formData.append(e.submitter.name, e.submitter.value || '1');
                }

                if (method === 'GET') {
                    const params = new URLSearchParams(formData);
                    const cleanUrl = formUrl.href.split('?')[0];
                    fetchUrl = cleanUrl + '?' + params.toString();
                } else {
                    fetchOptions.body = formData;
                    // Invalidate cache on mutations
                    pageCache.clear();
                }

                const response = await fetch(fetchUrl, fetchOptions);
                const html = await response.text();

                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                swapDOM(doc, response.url || fetchUrl);
                history.pushState({ url: response.url || fetchUrl }, '', response.url || fetchUrl);
            } catch (err) {
                console.error('[SPA Router] Form submission error:', err);
                form.submit(); // Native fallback
            } finally {
                ProgressBar.done();
            }
        });

        // Browser Back / Forward History Navigation
        window.addEventListener('popstate', function(e) {
            navigateTo(window.location.href, false);
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', attachListeners);
    } else {
        attachListeners();
    }

    // Expose Global Helper if needed
    window.SPARouter = {
        navigate: navigateTo,
        prefetch: prefetch,
        clearCache() { pageCache.clear(); }
    };
})();
