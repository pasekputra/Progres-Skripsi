import { createIcons, icons } from 'lucide';


window.lucide = {
    createIcons: () => createIcons({ icons }),
};

document.addEventListener('DOMContentLoaded', () => {
    window.lucide.createIcons();
});

// Pagination tanpa reload untuk elemen ber-atribut data-ajax-list
document.addEventListener('click', async (e) => {
    const link = e.target.closest('[data-ajax-list] nav[role="navigation"] a');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();

    const daftar = link.closest('[data-ajax-list]');
    daftar.style.opacity = '0.5';

    try {
        const respon = await fetch(link.href);
        if (!respon.ok) throw new Error('Gagal memuat');

        const html = await respon.text();
        const baru = new DOMParser().parseFromString(html, 'text/html').getElementById(daftar.id);

        daftar.innerHTML = baru.innerHTML;
        daftar.style.opacity = '';
        window.lucide.createIcons();
        history.pushState({}, '', link.href);
    } catch {
        window.location.href = link.href;
    }
});

window.addEventListener('popstate', () => {
    if (document.querySelector('[data-ajax-list]')) location.reload();
});