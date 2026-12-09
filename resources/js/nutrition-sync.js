const userId = document.body.dataset.syncUser;
const storageKey = userId ? `nutrition-update:${userId}` : null;
const regions = {
    favorites: ['favorites.index'],
    journal: ['journal-totals', 'journal-meals', 'journal-water', 'dashboard', 'suggestions', 'suggestions-heading'],
    profile: ['health-profile.edit', 'journal-totals', 'dashboard', 'suggestions', 'suggestions-heading'],
    notifications: ['notifications.history'],
};
const pending = new Set();
let fetching = false;

async function refresh() {
    if (fetching || !pending.size) return;
    // Keep an input in place while the user is editing that region.
    const active = document.activeElement;
    if (active?.matches('input, select, textarea') && pending.has(active.closest('[data-sync-region]')?.dataset.syncRegion)) return;
    const names = [...pending];
    pending.clear();
    fetching = true;
    try {
        const response = await fetch(location.href, { cache: 'no-store', headers: { Accept: 'text/html' } });
        if (!response.ok || response.redirected) return;
        const html = new DOMParser().parseFromString(await response.text(), 'text/html');
        for (const name of names) {
            const selector = `[data-sync-region="${name}"]`;
            const current = document.querySelector(selector);
            const incoming = html.querySelector(selector);
            if (current && incoming) current.replaceWith(incoming);
        }
    } catch {
        // The current page remains usable during a short network interruption.
    } finally {
        fetching = false;
        if (pending.size) void refresh();
    }
}

export function refreshNutrition(topic) {
    for (const name of regions[topic] ?? []) {
        if (document.querySelector(`[data-sync-region="${name}"]`)) pending.add(name);
    }
    return refresh();
}

export function publishNutrition(topic) {
    if (!storageKey || !Object.hasOwn(regions, topic)) return;
    try {
        localStorage.setItem(storageKey, JSON.stringify({ topic, id: Date.now() + Math.random() }));
    } catch { /* Storage can be disabled by browser policy. */ }
}

document.addEventListener('focusout', () => setTimeout(refresh, 0));
window.addEventListener('storage', event => {
    if (!storageKey || event.key !== storageKey || !event.newValue) return;
    try {
        const { topic } = JSON.parse(event.newValue);
        if (!Object.hasOwn(regions, topic)) return;
        void refreshNutrition(topic);
        window.dispatchEvent(new Event('nutrition-notification-created'));
    } catch { /* Ignore invalid storage entries. */ }
});
publishNutrition(document.body.dataset.syncEvent);
