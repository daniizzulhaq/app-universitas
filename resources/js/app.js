import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

Alpine.data('siteNavigation', () => ({
    mobile: false,
    search: false,
    scrolled: false,
    returnFocus: null,
    previousOverflow: '',
    init() {
        this.$watch('mobile', (open) => this.syncDialog(open, 'mobileClose'));
        this.$watch('search', (open) => this.syncDialog(open, 'searchInput'));
        const desktop = window.matchMedia('(min-width: 1280px)');
        this.desktopQuery = desktop;
        this.desktopListener = (event) => { if (event.matches) this.mobile = false; };
        desktop.addEventListener('change', this.desktopListener);
    },
    syncDialog(open, ref) {
        if (open) {
            this.returnFocus = document.activeElement;
            this.previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => this.$refs[ref]?.focus());
        } else if (!this.mobile && !this.search) {
            document.body.style.overflow = this.previousOverflow;
            this.returnFocus?.focus();
        }
    },
    trapFocus(event) {
        const dialog = this.mobile ? this.$refs.mobileDialog : (this.search ? this.$refs.searchDialog : null);
        if (!dialog) return;
        const elements = [...dialog.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex="0"]')]
            .filter((element) => element.getClientRects().length > 0);
        const first = elements[0];
        const last = elements.at(-1);
        if (event.shiftKey && (document.activeElement === first || !dialog.contains(document.activeElement))) {
            event.preventDefault();
            last?.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !dialog.contains(document.activeElement))) {
            event.preventDefault();
            first?.focus();
        }
    },
    destroy() {
        this.desktopQuery?.removeEventListener('change', this.desktopListener);
        if (this.mobile || this.search) document.body.style.overflow = this.previousOverflow;
    },
}));

/**
 * Lightbox galeri sederhana: x-data="lightbox(['url1', 'url2'], ['caption1', ...])"
 */
Alpine.data('lightbox', (images = [], captions = []) => ({
    images,
    captions,
    open: false,
    index: 0,
    show(i) {
        this.index = i;
        this.open = true;
        document.body.classList.add('overflow-hidden');
    },
    close() {
        this.open = false;
        document.body.classList.remove('overflow-hidden');
    },
    next() {
        this.index = (this.index + 1) % this.images.length;
    },
    prev() {
        this.index = (this.index - 1 + this.images.length) % this.images.length;
    },
}));

/** Preview gambar sebelum upload (admin). */
Alpine.data('imagePreview', (initial = null) => ({
    preview: initial,
    removed: false,
    pick(event) {
        const [file] = event.target.files;
        if (file) {
            this.preview = URL.createObjectURL(file);
            this.removed = false;
        }
    },
    clear() {
        this.preview = null;
        this.removed = true;
        this.$refs.input.value = '';
    },
}));

window.Alpine = Alpine;
Alpine.start();
