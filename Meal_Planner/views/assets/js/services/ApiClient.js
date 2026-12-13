/**
 * NutriTunsi - App-Local ApiClient
 * Centralized HTTP client for MVC JSON endpoints with automatic CSRF protection.
 */
class ApiClient {
    static getCsrfToken() {
        if (typeof window !== 'undefined') {
            if (window.NUTRITUNSI_SERVER && window.NUTRITUNSI_SERVER.csrfToken) {
                return window.NUTRITUNSI_SERVER.csrfToken;
            }
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) return meta.getAttribute('content') || '';
        }
        return '';
    }

    static extractNumericId(id) {
        if (typeof id === 'number') return id;
        if (typeof id === 'string') {
            const match = id.match(/(\d+)$/);
            if (match) return parseInt(match[1], 10);
        }
        return 0;
    }

    static async request(url, method = 'GET', body = null) {
        if (typeof fetch === 'undefined') {
            return { success: false, message: 'Fetch unavailable in non-browser environment.' };
        }
        const headers = { 'X-Requested-With': 'XMLHttpRequest' };
        if (typeof I18nService !== 'undefined') headers['X-Language'] = I18nService.getLanguage();
        const csrf = this.getCsrfToken();
        if (csrf) headers['X-CSRF-TOKEN'] = csrf;

        const options = { method, credentials: 'same-origin', headers };
        if (body !== null && method !== 'GET') {
            headers['Content-Type'] = 'application/json';
            const payload = typeof body === 'object' ? { ...body, _csrf_token: csrf } : body;
            options.body = JSON.stringify(payload);
        }

        try {
            const res = await fetch(url, options);
            const data = await res.json().catch(() => ({
                success: false,
                message: (typeof I18nService !== 'undefined' ? I18nService.t('common_server_error').replace('{status}', String(res.status)) : `Server error (HTTP ${res.status})`)
            }));
            if (data && data.data && data.data.csrfToken && window.NUTRITUNSI_SERVER) {
                window.NUTRITUNSI_SERVER.csrfToken = data.data.csrfToken;
            }
            if (data && typeof data.message === 'string' && typeof I18nService !== 'undefined') {
                data.message = I18nService.text(data.message);
            }
            return data;
        } catch (err) {
            return { success: false, offline: true, message: (typeof I18nService !== 'undefined' ? I18nService.t('planner_network') : 'Network error.') };
        }
    }

    static get(url) { return this.request(url, 'GET', null); }
    static post(url, body = {}) { return this.request(url, 'POST', body); }
    static delete(url, body = null) { return this.request(url, 'DELETE', body); }
}

if (typeof module !== 'undefined' && module.exports) {
    module.exports = ApiClient;
}
