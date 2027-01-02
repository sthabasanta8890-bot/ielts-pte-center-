import '@fontsource-variable/manrope';
import '@fontsource-variable/dm-sans';
import '@fontsource/caveat/latin-600.css';
import '@fontsource-variable/playfair-display';
import Alpine from 'alpinejs';

/** Practice-test timer with background saving. The server enforces the real deadline. */
Alpine.data('testTimer', (seconds, saveUrl, token) => ({
    left: seconds,
    status: '',
    pending: null,
    init() {
        const end = Date.now() + seconds * 1000;
        const tick = () => {
            this.left = Math.max(0, Math.round((end - Date.now()) / 1000));
            if (this.left === 0) {
                clearInterval(timer);
                this.$refs.form.submit();
            }
        };
        const timer = setInterval(tick, 500);
    },
    get clock() {
        return `${Math.floor(this.left / 60)}:${String(this.left % 60).padStart(2, '0')}`;
    },
    queueSave() {
        clearTimeout(this.pending);
        this.pending = setTimeout(() => this.save(), 600);
    },
    async save() {
        const data = new FormData(this.$refs.form);
        data.set('_method', 'PATCH');
        try {
            const res = await fetch(saveUrl, { method: 'POST', body: data, headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json' } });
            this.status = res.ok ? 'Saved' : 'Not saved';
        } catch {
            this.status = 'Not saved - check your connection';
        }
    },
}));

/** Live Google rating. Stays empty if it is not set up or Google cannot be reached. */
Alpine.data('googleRating', (url) => ({
    rating: null,
    count: 0,
    link: null,
    async init() {
        if (!url) {
            return;
        }
        try {
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const data = res.ok ? await res.json() : {};
            if (data.rating) {
                this.rating = data.rating;
                this.count = data.count;
                this.link = data.url;
            }
        } catch {
            // Keep the normal text.
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
