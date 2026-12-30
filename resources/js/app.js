import '@fontsource-variable/plus-jakarta-sans';
import '@fontsource/caveat/latin-600.css';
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

window.Alpine = Alpine;
Alpine.start();
