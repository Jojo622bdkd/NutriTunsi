/**
 * NutriTunsi - Standalone App UI Controller
 */
window.NutriTunsi = {
    async init() {
        this.initNavbar();
        this.initBackToTop();
        this.initIcons();
    },
    initIcons() {
        if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
        }
    },
    initNavbar() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('scrolled', window.scrollY > 20);
            });
        }
        const mobileToggle = document.getElementById('mobile-nav-toggle');
        const navLinks = document.getElementById('nav-links');
        if (mobileToggle && navLinks) {
            mobileToggle.addEventListener('click', () => navLinks.classList.toggle('show-mobile'));
        }
    },
    initBackToTop() {
        const btn = document.getElementById('back-to-top-btn');
        if (!btn) return;
        window.addEventListener('scroll', () => {
            btn.style.display = window.scrollY > 300 ? 'flex' : 'none';
        });
        btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    },
    showToast(message, type = 'info') {
        const container = document.getElementById('toast-container') || (() => {
            const d = document.createElement('div');
            d.id = 'toast-container';
            d.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
            document.body.appendChild(d);
            return d;
        })();
        const el = document.createElement('div');
        el.className = `toast toast-${type}`;
        el.style.cssText = 'background:#174C35;color:#fff;padding:12px 18px;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.15);font-size:.9rem;';
        if (type === 'error') el.style.background = '#b91c1c';
        if (type === 'success') el.style.background = '#23834F';
        el.textContent = message;
        container.appendChild(el);
        setTimeout(() => el.remove(), 3500);
    }
};
document.addEventListener('invalid', (event) => {
    const field = event.target;
    if (field && field.required && !field.validity.valid && typeof I18nService !== 'undefined') {
        field.setCustomValidity(I18nService.t('recipe_required'));
    }
}, true);
document.addEventListener('input', (event) => {
    if (event.target && typeof event.target.setCustomValidity === 'function') event.target.setCustomValidity('');
}, true);
document.addEventListener('DOMContentLoaded', () => window.NutriTunsi.init());
