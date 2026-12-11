// Fills every <span data-served-by="/path"> with the X-Served-By header the
// app returns for that path, so readers see which app answered it.
document.querySelectorAll('[data-served-by]').forEach(async (el) => {
    const path = el.dataset.servedBy;
    el.textContent = '…';
    try {
        const response = await fetch(path, { method: 'HEAD', credentials: 'same-origin', redirect: 'manual' });
        const by = response.headers.get('X-Served-By') || 'unknown';
        el.textContent = by;
        el.className = 'served-by ' + by.split('-')[0];
        el.title = by + ' answered ' + path;
    } catch {
        el.textContent = 'unavailable';
    }
});
