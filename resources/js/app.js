

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { publishNutrition, refreshNutrition } from './nutrition-sync';
import { catalogShare, catalogSuggestions } from './catalog';

window.Alpine = Alpine;

Alpine.data('currentLocation', () => ({
    locating: false,
    locationError: '',
    locate() {
        const form = this.$refs.locationForm;
        if (!navigator.geolocation) {
            this.locationError = form.dataset.unsupportedLocation;
            return;
        }
        this.locating = true;
        this.locationError = '';
        navigator.geolocation.getCurrentPosition(position => {
            form.elements.latitude.value = position.coords.latitude;
            form.elements.longitude.value = position.coords.longitude;
            form.submit();
        }, error => {
            this.locating = false;
            this.locationError = error.code === 1 ? form.dataset.deniedLocation : form.dataset.failedLocation;
        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
    },
}));
window.Chart = Chart;

document.addEventListener('error', (event) => {
    const image = event.target;
    if (!(image instanceof HTMLImageElement) || !image.dataset.catalogFallback) return;
    const fallback = image.dataset.catalogFallback;
    delete image.dataset.catalogFallback;
    image.alt = '';
    image.src = fallback;
    image.nextElementSibling?.classList.remove('hidden');
}, true);

Alpine.data('nutritionSlider', (total, delay = 5000) => ({
    current: 0,
    total,
    timer: null,
    next() { this.current = (this.current + 1) % this.total; },
    prev() { this.current = (this.current - 1 + this.total) % this.total; },
    goTo(index) { this.current = index; this.start(); },
    start() { this.stop(); if (this.total > 1) this.timer = setInterval(() => this.next(), delay); },
    stop() { if (this.timer) clearInterval(this.timer); this.timer = null; },
    destroy() { this.stop(); },
}));

Alpine.data('notificationBell', () => ({
    open: false,
    unread: 0,
    items: [],
    timer: null,
    onRefresh: null,
    async refresh() {
        try {
            const response = await fetch('/notifications', { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!response.ok) return;
            const data = await response.json();
            this.unread = data.unread_count;
            this.items = data.items;
        } catch { /* A short network interruption should not break the page. */ }
    },
    async read(item) {
        if (!item.read) {
            const response = await fetch(`/notifications/${encodeURIComponent(item.id)}/read`, {
                method: 'PATCH', credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            });
            if (response.ok) {
                publishNutrition('notifications');
                void refreshNutrition('notifications');
                await this.refresh();
            }
        }
        if (item.url?.startsWith('/')) {
            const destination = new URL(item.url, window.location.origin);
            if (destination.origin === window.location.origin) window.location.assign(destination);
        }
    },
    init() { this.refresh(); this.timer = setInterval(() => this.refresh(), 5000); this.onRefresh = () => this.refresh(); window.addEventListener('nutrition-notification-created', this.onRefresh); },
    destroy() { if (this.timer) clearInterval(this.timer); window.removeEventListener('nutrition-notification-created', this.onRefresh); },
}));

Alpine.data('catalogSuggestions', catalogSuggestions);
Alpine.data('catalogShare', catalogShare);
Alpine.start();
Alpine.store('nutrition', { isLoading: false, totals: {}, macroPercent: {}, waterTotal: 0, warnings: [] });

window.toggleNutritionTheme = () => {
    const dark = !document.documentElement.classList.contains('dark');
    document.documentElement.classList.toggle('dark', dark);
    localStorage.setItem('nutrition-theme', dark ? 'dark' : 'light');
};

const loadingOverlay = () => document.getElementById('global-loading');
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.matches('[data-nutrition-ajax]') || !form.checkValidity()) return;
    event.preventDefault();
    if (form.dataset.submitting === 'true') return;
    form.dataset.submitting = 'true';
    Alpine.store('nutrition').isLoading = true;
    const button = form.querySelector('button[type="submit"], button:not([type])');
    if (button) button.disabled = true;
    try {
        const payload = Object.fromEntries(new FormData(form).entries());
        const response = await fetch(form.action, {
            method: form.method,
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify(payload),
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat().join(' ') || 'Không thể lưu dữ liệu.');
        document.querySelectorAll('[data-nutrition-value]').forEach((node) => {
            const key = node.dataset.nutritionValue;
            if (data.totals?.[key] !== undefined) node.textContent = data.totals[key];
            if (key === 'water_total' && data.water_total !== undefined) node.textContent = data.water_total;
        });
        document.querySelectorAll('[data-calorie-progress]').forEach((node) => {
            node.style.width = `${Math.min(100, data.calorie_progress || 0)}%`;
        });
        if (data.macro_percent) {
            Object.entries(data.macro_percent).forEach(([key, percent]) => {
                document.querySelectorAll(`[data-macro-progress="${key}"]`).forEach((node) => { node.style.width = `${Math.min(100, percent)}%`; });
                document.querySelectorAll(`[data-macro-percent="${key}"]`).forEach((node) => { node.textContent = `${percent}%`; });
            });
        }
        const nutrition = Alpine.store('nutrition');
        nutrition.totals = data.totals || nutrition.totals;
        nutrition.macroPercent = data.macro_percent || nutrition.macroPercent;
        nutrition.waterTotal = data.water_total ?? nutrition.waterTotal;
        nutrition.warnings = data.warnings || nutrition.warnings;
        if (form.hasAttribute('data-favorite-toggle') && typeof data.is_favorited === 'boolean' && button) {
            const english = document.documentElement.lang === 'en';
            document.querySelectorAll('[data-favorite-toggle]').forEach((target) => {
                if (target.action !== form.action) return;
                const toggle = target.querySelector('button');
                if (!toggle) return;
                const count = toggle.querySelector('[data-favorite-count]');
                if (count) count.textContent = data.favorite_count;
                else toggle.textContent = data.is_favorited ? (english ? '♥ Favorited' : '♥ Đã yêu thích') : (english ? '♡ Favorite' : '♡ Yêu thích');
                toggle.setAttribute('aria-pressed', String(data.is_favorited));
                if (target.elements.favorite) target.elements.favorite.value = data.is_favorited ? '0' : '1';
            });
        }
        if (data.warnings) {
            const box = document.querySelector('[data-nutrition-warnings]');
            if (box) box.replaceChildren(...data.warnings.map((warning) => {
                const item = document.createElement('p');
                item.className = 'rounded-xl bg-amber-100 p-3 text-amber-900 dark:bg-amber-950 dark:text-amber-100';
                item.textContent = warning.message;
                return item;
            }));
        }
        const topic = form.hasAttribute('data-favorite-toggle') ? 'favorites' : 'journal';
        publishNutrition(topic);
        if (topic === 'journal' || (topic === 'favorites' && form.closest('[data-sync-region="favorites.index"]'))) void refreshNutrition(topic);
        window.dispatchEvent(new CustomEvent('nutrition:updated', { detail: data }));
        window.dispatchEvent(new Event('nutrition-notification-created'));
        Object.values(window.Chart?.instances || {}).forEach((chart) => chart.update());
        const toast = document.createElement('div');
        toast.className = 'fixed right-4 top-20 z-[100] rounded-lg bg-emerald-100 px-4 py-3 text-emerald-950 shadow-lg';
        toast.role = 'status';
        toast.textContent = data.message || (document.documentElement.lang === 'en' ? 'Updated.' : 'Đã cập nhật.');
        document.body.append(toast);
        setTimeout(() => toast.remove(), 3000);
    } catch (error) {
        const toast = document.createElement('div');
        toast.className = 'fixed right-4 top-20 z-[100] rounded-lg bg-red-100 px-4 py-3 text-red-950 shadow-lg';
        toast.role = 'alert';
        toast.textContent = error.message;
        document.body.append(toast);
        setTimeout(() => toast.remove(), 3000);
    } finally {
        delete form.dataset.submitting;
        Alpine.store('nutrition').isLoading = false;
        if (button) button.disabled = false;
    }
}, true);
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.dataset.noLoading !== undefined || form.matches('[data-nutrition-ajax]') || !form.checkValidity()) return;
    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }
    form.dataset.submitting = 'true';
    if (form.matches('[data-list-filter]')) {
        document.querySelectorAll('[data-list-skeleton]').forEach((item) => { item.hidden = false; item.classList.remove('hidden'); });
    }
    form.querySelectorAll('button[type="submit"], button:not([type])').forEach((button) => {
        button.disabled = true;
    });
    const overlay = loadingOverlay();
    if (overlay) overlay.hidden = false;
});
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link || link.target === '_blank' || link.hasAttribute('download') || link.origin !== window.location.origin || link.hash) return;
    const overlay = loadingOverlay();
    if (overlay) overlay.hidden = false;
});
window.addEventListener('pageshow', () => {
    const overlay = loadingOverlay();
    if (overlay) overlay.hidden = true;
    document.querySelectorAll('[data-list-skeleton]').forEach((item) => { item.hidden = true; item.classList.add('hidden'); });
    document.querySelectorAll('form[data-submitting]').forEach((form) => {
        delete form.dataset.submitting;
        form.querySelectorAll('button[type="submit"], button:not([type])').forEach((button) => {
            button.disabled = false;
        });
    });
});

window.enableNutritionReminders = async (button) => {
    if (!('Notification' in window)) {
        button.textContent = button.dataset.notificationsUnsupported;
        return;
    }

    const permission = await Notification.requestPermission();
    button.textContent = permission === 'granted' ? button.dataset.notificationsGranted : button.dataset.notificationsDenied;
};

async function showReminder(key, title, body) {
    const today = new Date().toISOString().slice(0, 10);
    const storageKey = `nutrition-reminder-${key}-${today}`;
    if (localStorage.getItem(storageKey) || Notification.permission !== 'granted') return;

    localStorage.setItem(storageKey, 'shown');
    const registration = await navigator.serviceWorker.ready;
    await registration.showNotification(title, { body, icon: '/favicon.ico', tag: storageKey });
}

async function checkNutritionReminders() {
    if (!('serviceWorker' in navigator) || !('Notification' in window)) return;

    let reminders = {};
    try {
        reminders = JSON.parse(document.body.dataset.reminders || '{}');
    } catch {
        return;
    }

    const now = new Date();
    if (reminders.meals && now.getMinutes() < 10 && [7, 12, 18].includes(now.getHours())) {
        await showReminder(`meal-${now.getHours()}`, 'Đến giờ ăn', 'Hãy chọn khẩu phần phù hợp và ghi lại bữa ăn của bạn.');
    }
    if (reminders.water && now.getMinutes() < 10 && now.getHours() >= 8 && now.getHours() <= 20 && now.getHours() % 2 === 0) {
        await showReminder(`water-${now.getHours()}`, 'Nhắc uống nước', 'Uống một ly nước và cập nhật nhật ký nước nhé.');
    }
}

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').then(() => {
        checkNutritionReminders();
        setInterval(checkNutritionReminders, 60_000);
    });
}
