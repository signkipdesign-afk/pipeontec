document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Drawer
    const mobileToggle = document.getElementById('pt-mobile-toggle');
    const mobileDrawer = document.getElementById('pt-mobile-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = !mobileDrawer.hidden;
            mobileDrawer.hidden = isOpen;
            mobileToggle.setAttribute('aria-expanded', String(!isOpen));
        });
    }

    // 2. Live AJAX Search
    const searchInput = document.getElementById('pt-live-search-input');
    const searchResults = document.getElementById('pt-live-search-results');
    let searchTimer = null;

    if (searchInput && searchResults) {
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const q = searchInput.value.trim();
            if (q.length < 2) {
                searchResults.hidden = true;
                searchResults.innerHTML = '';
                return;
            }
            searchTimer = setTimeout(async () => {
                try {
                    const res = await fetch('/api/search?q=' + encodeURIComponent(q));
                    const data = await res.json();
                    if (!data.results || data.results.length === 0) {
                        searchResults.innerHTML = '<div class="pt-sr-empty">No matching results found.</div>';
                    } else {
                        searchResults.innerHTML = data.results.map(item => `
                            <a href="${item.url}" class="pt-sr-item">
                                <span class="pt-sr-type">${item.type}</span>
                                <span class="pt-sr-title">${item.title}</span>
                            </a>
                        `).join('');
                    }
                    searchResults.hidden = false;
                } catch (e) {
                    searchResults.hidden = true;
                }
            }, 220);
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.pt-search-wrap')) {
                searchResults.hidden = true;
            }
        });
    }

    // 3. FAQ Accordion (Native + Imported ElementsKit Blog FAQs)
    document.querySelectorAll('.pt-faq-q').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.pt-faq-item');
            const answer = item.querySelector('.pt-faq-a');
            const isOpen = item.classList.contains('is-open');
            item.classList.toggle('is-open', !isOpen);
            btn.setAttribute('aria-expanded', String(!isOpen));
            answer.hidden = isOpen;
        });
    });

    document.querySelectorAll('.pt-blog-prose .ekit-accordion--toggler').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const card = link.closest('.elementskit-card');
            if (card) card.classList.toggle('is-collapsed');
        });
    });

    // 4. AJAX Inquiry / Contact Forms
    document.querySelectorAll('.pt-inquiry-form').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const statusEl = form.querySelector('.pt-form-status');
            const submitBtn = form.querySelector('button[type="submit"]');
            const fd = new FormData(form);
            fd.append('source', form.dataset.source || 'Website');

            submitBtn.disabled = true;
            statusEl.className = 'pt-form-status';
            statusEl.textContent = 'Sending your enquiry...';

            try {
                const res = await fetch('/api/inquiry', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    statusEl.classList.add('is-success');
                    statusEl.textContent = data.message;
                    form.reset();
                } else {
                    statusEl.classList.add('is-error');
                    statusEl.textContent = data.message || 'Please check your details and try again.';
                }
            } catch (err) {
                statusEl.classList.add('is-error');
                statusEl.textContent = 'Network error. Please call +971 50 398 5146 or try again.';
            } finally {
                submitBtn.disabled = false;
            }
        });
    });

    // 5. Animated Stats Counter
    const counters = document.querySelectorAll('.pt-counter[data-target]');
    if (counters.length && 'IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const raw = el.dataset.target || '';
                const match = raw.match(/^([\d.]+)(.*)$/);
                if (!match) return;
                const target = parseFloat(match[1]);
                const suffix = match[2] || '';
                const isFloat = raw.includes('.');
                let start = 0;
                const duration = 1100;
                const startTime = performance.now();
                const tick = (now) => {
                    const p = Math.min(1, (now - startTime) / duration);
                    const val = start + (target - start) * (1 - Math.pow(1 - p, 3));
                    el.textContent = (isFloat ? val.toFixed(1) : Math.round(val)) + suffix;
                    if (p < 1) requestAnimationFrame(tick);
                    else el.textContent = raw;
                };
                requestAnimationFrame(tick);
                obs.unobserve(el);
            });
        }, { threshold: 0.3 });
        counters.forEach(c => obs.observe(c));
    }

    // 6. WhatsApp Widget Toggle
    const waToggle = document.getElementById('pt-wa-toggle');
    const waCard = document.getElementById('pt-wa-card');
    const waClose = document.getElementById('pt-wa-close');
    if (waToggle && waCard) {
        waToggle.addEventListener('click', () => { waCard.hidden = !waCard.hidden; });
    }
    if (waClose && waCard) {
        waClose.addEventListener('click', () => { waCard.hidden = true; });
    }

    // 7. Capabilities Modal & Legal Modal
    const capModal = document.getElementById('pt-capabilities-modal');
    const openCapBtn = document.getElementById('pt-open-capabilities');
    if (openCapBtn && capModal) {
        openCapBtn.addEventListener('click', () => { capModal.hidden = false; });
    }

    const legalModal = document.getElementById('pt-legal-modal');
    const legalTitle = document.getElementById('pt-legal-title');
    const legalBody = document.getElementById('pt-legal-body');
    const legalContent = {
        terms: {
            title: 'Terms of Service',
            html: '<p>All pipeline intervention, hot tapping, pipe freezing, and equipment supply services provided by PIPEONTEC Specialty Services are governed by mutually agreed project method statements, ASME/API engineering standards, and UAE commercial terms.</p>'
        },
        privacy: {
            title: 'Privacy Policy',
            html: '<p>PIPEONTEC collects contact information submitted through enquiry forms solely to respond to technical consultations, commercial proposals, and engineering support requests. We never sell or share client data with third parties.</p>'
        },
        cookies: {
            title: 'Cookie Policy',
            html: '<p>This website uses essential session cookies to support site navigation, search, and enquiry submission.</p>'
        }
    };

    document.querySelectorAll('[data-legal]').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const key = link.dataset.legal;
            if (legalModal && legalContent[key]) {
                legalTitle.textContent = legalContent[key].title;
                legalBody.innerHTML = legalContent[key].html;
                legalModal.hidden = false;
            }
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach(el => {
        el.addEventListener('click', () => {
            const m = el.closest('.pt-modal');
            if (m) m.hidden = true;
        });
    });
});
