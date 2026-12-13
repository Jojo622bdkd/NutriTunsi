/** NutriTunsi's shared FR/EN/AR translation engine. French remains the default. */
class I18nService {
    static currentLang = 'fr';
    static translations = {
        fr: typeof TRANSLATIONS_FR !== 'undefined' ? TRANSLATIONS_FR : {},
        en: typeof TRANSLATIONS_EN !== 'undefined' ? TRANSLATIONS_EN : {},
        ar: typeof TRANSLATIONS_AR !== 'undefined' ? TRANSLATIONS_AR : {}
    };
    static nodeSources = new WeakMap();
    static attributeSources = new WeakMap();
    static sourceKeys = new Map();
    static initialized = false;
    static observer = null;
    static normalize(value) { return String(value).replace(/\s+/g, ' ').trim(); }
    static init() {
        if (this.initialized) return;
        this.initialized = true;
        Object.entries(this.translations.fr).forEach(([key, text]) => {
            if (!this.sourceKeys.has(this.normalize(text))) this.sourceKeys.set(this.normalize(text), key);
        });
        let savedLang;
        try { savedLang = localStorage.getItem('nutritunsi_lang'); } catch (_) { /* blocked storage */ }
        this.currentLang = ['fr', 'en', 'ar'].includes(savedLang) ? savedLang : (['fr', 'en', 'ar'].includes(document.documentElement.lang) ? document.documentElement.lang : 'fr');
        try { document.cookie = 'nutritunsi_lang=' + encodeURIComponent(this.currentLang) + '; path=/; max-age=31536000; samesite=lax'; } catch (_) {}
        this.applyLanguage(this.currentLang);
        // Translate newly inserted UI without replacing containers, listeners, input, or loaded data.
        this.observer = new MutationObserver(records => {
            const roots = new Set();
            records.forEach(record => {
                if (record.type === 'characterData') roots.add(record.target.parentElement);
                else if (record.type === 'attributes') roots.add(record.target);
                else record.addedNodes.forEach(node => roots.add(node.nodeType === 1 ? node : node.parentElement));
            });
            roots.forEach(root => { if (root?.isConnected) this.translateTree(root); });
        });
        this.observer.observe(document.body, { childList: true, subtree: true, characterData: true,
            attributes: true, attributeFilter: ['placeholder', 'title', 'aria-label', 'data-prompt', 'alt'] });
        window.addEventListener('storage', event => {
            if (event.key === 'nutritunsi_lang' && ['fr', 'en', 'ar'].includes(event.newValue)) {
                this.setLanguage(event.newValue);
            }
        });
    }
    static setLanguage(lang) {
        if (!['fr', 'en', 'ar'].includes(lang)) return;
        const changed = this.currentLang !== lang;
        this.currentLang = lang;
        try { localStorage.setItem('nutritunsi_lang', lang); } catch (_) { /* still switches in memory */ }
        try { document.cookie = 'nutritunsi_lang=' + encodeURIComponent(lang) + '; path=/; max-age=31536000; samesite=lax'; } catch (_) {}
        if (changed) {
            // Reload the same route so PHP-rendered database fields are fetched in the new locale.
            window.location.reload();
            return;
        }
        this.applyLanguage(lang);
        window.dispatchEvent(new CustomEvent('nutritunsi:lang-changed', { detail: { lang } }));
        this.translateTree(document.body);
    }
    static getLanguage() { return this.currentLang; }
    static localized(value) {
        return value && typeof value === 'object' ? value[this.currentLang] || value.fr || '' : value || '';
    }
    static number(value) { return new Intl.NumberFormat(this.currentLang === 'ar' ? 'ar-TN' : this.currentLang + '-TN').format(value); }
    static category(value) {
        const keys = { traditional: 'cat_traditional', sport: 'cat_sport', wellness: 'cat_wellness', waste: 'cat_waste_reduction', 'waste-reduction': 'cat_waste_reduction' };
        return this.t(keys[value] || ('cat_' + value), value);
    }
    static t(key, fallback = '') {
        return this.translations[this.currentLang]?.[key] || this.translations.fr[key] || fallback || key;
    }
    static format(key, values = {}, fallback = '') {
        return this.t(key, fallback).replace(/\{([a-zA-Z0-9_]+)\}/g, (match, name) =>
            Object.prototype.hasOwnProperty.call(values, name) ? String(values[name]) : match);
    }
    static text(source) {
        const key = this.sourceKeys.get(this.normalize(source));
        return key ? this.t(key, source) : source;
    }
    static translateTree(root) {
        if (!root || root.closest?.('[data-i18n-ignore], script, style, pre, code, .user-bubble, .user-authored')) return;
        const elements = [root, ...root.querySelectorAll('*')];
        elements.forEach(el => {
            if (el.closest('[data-i18n-ignore], script, style, pre, code, .user-bubble, .user-authored')) return;
            const key = el.getAttribute('data-i18n');
            // Only replace direct text: never destroy icons, input elements, or nested links.
            if (key) {
                const text = this.t(key);
                const directTexts = [...el.childNodes].filter(node => node.nodeType === 3 && node.textContent.trim());
                if (directTexts.length === 1 && directTexts[0].textContent.trim() !== text) directTexts[0].textContent = text;
                else if (!el.children.length && el.textContent !== text) el.textContent = text;
            }
            ['placeholder', 'title', 'aria-label', 'data-prompt', 'alt'].forEach(attr => {
                const marker = 'data-i18n-' + (attr === 'data-prompt' ? 'prompt' : attr);
                let attrKey = el.getAttribute(marker);
                const value = el.getAttribute(attr);
                if (value === null) return;
                let sources = this.attributeSources.get(el);
                if (!sources) { sources = {}; this.attributeSources.set(el, sources); }
                const previous = sources[attr];
                if (previous && value === previous.translated) attrKey ||= previous.key;
                else if (!attrKey) attrKey = this.sourceKeys.get(this.normalize(value));
                if (attrKey) {
                    const translated = this.t(attrKey, value);
                    sources[attr] = { key: attrKey, translated };
                    if (value !== translated) el.setAttribute(attr, translated);
                }
            });
            [...el.childNodes].filter(node => node.nodeType === 3 && el.tagName !== 'TEXTAREA').forEach(node => {
                if (key || !node.textContent.trim()) return;
                const old = this.nodeSources.get(node);
                const source = old && node.textContent === old.translated ? old.source : node.textContent;
                const normalized = this.normalize(source);
                const sourceKey = this.sourceKeys.get(normalized);
                if (!sourceKey) return;
                const translated = source.match(/^\s*/)[0] + this.t(sourceKey, normalized) + source.match(/\s*$/)[0];
                this.nodeSources.set(node, { source, translated });
                if (node.textContent !== translated) node.textContent = translated;
                // Runtime source associations stay in WeakMap, not sticky DOM markers.
            });
        });
    }
    static applyLanguage(lang) {
        document.documentElement.lang = lang;
        document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
        this.translateTree(document.body);
        document.querySelectorAll('.lang-option-btn, .lang-btn').forEach(btn => {
            const active = btn.getAttribute('data-lang') === lang;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', String(active));
        });
        const display = document.getElementById('current-lang-display');
        if (display) display.textContent = lang.toUpperCase();
    }
}
if (typeof document !== 'undefined') document.addEventListener('DOMContentLoaded', () => I18nService.init());
if (typeof module !== 'undefined' && module.exports) module.exports = I18nService;
