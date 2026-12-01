// Comportements du back-office, pilotés uniquement par des attributs data-*.

// <form data-confirm="Message"> : demande confirmation avant un envoi destructeur.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

// <input type="file" data-preview="#image"> : affiche l'image choisie avant l'envoi.
document.addEventListener('change', (event) => {
    const input = event.target;

    if (!(input instanceof HTMLInputElement) || !input.dataset.preview) {
        return;
    }

    const preview = document.querySelector(input.dataset.preview);

    if (!(preview instanceof HTMLImageElement)) {
        return;
    }

    if (preview.src.startsWith('blob:')) {
        URL.revokeObjectURL(preview.src);
    }

    const file = input.files?.[0];
    const source = file ? URL.createObjectURL(file) : preview.dataset.original;

    if (source) {
        // La nouvelle image arrive en fondu une fois chargée, plutôt que de remplacer l'ancienne d'un coup.
        preview.addEventListener('load', () => preview.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 240, easing: 'ease-out' }), { once: true });
        preview.src = source;
    } else {
        preview.removeAttribute('src');
    }

    preview.hidden = !source;
});

// <p data-toast="success|warning|danger"> : le message flash sort de la page et s'affiche en toast en haut de l'écran.
// Une confirmation se referme seule (sauf tant que la souris ou le focus sont dessus) ; une erreur attend qu'on la ferme.
// Sans JavaScript, il reste un simple message au-dessus du contenu.
const TOAST_DELAY = 5000;
// Doit rester égale à la durée de toast-out dans admin.css.
const TOAST_EXIT_MS = 200;

const flashMessages = document.querySelectorAll('[data-toast]');

if (flashMessages.length > 0) {
    const stack = document.createElement('section');
    stack.className = 'toast-stack';
    stack.setAttribute('aria-label', 'Notifications');
    document.body.append(stack);

    flashMessages.forEach((toast) => {
        const type = toast.dataset.toast;
        const close = document.createElement('button');
        let timer = null;

        const dismiss = () => {
            if (toast.classList.contains('toast--leaving')) {
                return;
            }

            clearTimeout(timer);
            toast.classList.add('toast--leaving');
            setTimeout(() => toast.remove(), TOAST_EXIT_MS);
        };

        const arm = () => {
            clearTimeout(timer);

            if (type !== 'danger') {
                timer = setTimeout(dismiss, TOAST_DELAY);
            }
        };

        close.type = 'button';
        close.className = 'toast__close';
        close.setAttribute('aria-label', 'Fermer le message');
        close.textContent = '×';
        close.addEventListener('click', dismiss);

        toast.className = `toast toast--${type}`;
        toast.append(close);
        toast.addEventListener('pointerenter', () => clearTimeout(timer));
        toast.addEventListener('pointerleave', arm);
        toast.addEventListener('focusin', () => clearTimeout(timer));
        toast.addEventListener('focusout', arm);
        stack.append(toast);
        arm();
    });
}
