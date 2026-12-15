const dismissToast = (toast) => {
    toast.classList.add('transition', 'duration-300', 'opacity-0', 'translate-y-2');
    setTimeout(() => toast.remove(), 300);
};

document.querySelectorAll('[data-toast]').forEach((toast) => {
    toast.querySelector('[data-dismiss-toast]')?.addEventListener('click', () => dismissToast(toast));
    setTimeout(() => dismissToast(toast), 5000);
});

// Close open <details> menus when clicking outside or pressing Escape.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details[open]').forEach((details) => {
        if (!details.contains(event.target)) {
            details.removeAttribute('open');
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('details[open]').forEach((details) => details.removeAttribute('open'));
    }
});

// Auto submit filter forms on change.
document.querySelectorAll('[data-auto-submit]').forEach((field) => {
    field.addEventListener('change', () => field.form?.requestSubmit());
});
