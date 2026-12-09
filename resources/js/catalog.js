export const catalogSuggestions = () => ({
    items: [],
    timer: null,
    request: null,
    open: false,
    active: -1,
    announcement: '',
    close() {
        clearTimeout(this.timer);
        this.request?.abort();
        this.open = false;
        this.active = -1;
        this.announcement = '';
    },
    destroy() { this.close(); },
    onBlur(event) {
        if (!this.$root.contains(event.relatedTarget)) this.close();
    },
    queue() {
        this.close();
        const query = this.$refs.input.value.trim();
        if (query.length < 2) return;
        this.timer = setTimeout(() => this.load(query), 220);
    },
    async load(query) {
        const controller = new AbortController();
        this.request = controller;
        const url = new URL(this.$root.dataset.suggestUrl, location.origin);
        url.searchParams.set('q', query);
        const type = this.$root.dataset.suggestType;
        if (type) url.searchParams.set('type', type);
        try {
            const response = await fetch(url, { signal: controller.signal, headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const { items } = await response.json();
            if (controller.signal.aborted || !this.$root.contains(document.activeElement)) return;
            this.items = items;
            this.open = items.length > 0;
            this.announcement = this.open ? this.$root.dataset.suggestCount.replace(':count', items.length) : '';
        } catch {
            // The regular search form works when suggestions are unavailable.
        }
    },
    move(event, step) {
        if (!this.open) return;
        event.preventDefault();
        this.active = this.active < 0 ? (step === 1 ? 0 : this.items.length - 1) :
            (this.active + step + this.items.length) % this.items.length;
        this.$nextTick(() => this.$root.querySelector('[aria-selected="true"]')?.scrollIntoView({ block: 'nearest' }));
    },
    choose(event) {
        if (!this.open || this.active < 0) return;
        event.preventDefault();
        location.assign(this.items[this.active].url);
    },
    dismiss(event) {
        if (!this.open) return;
        event.preventDefault();
        this.close();
    },
});

export const catalogShare = () => ({
    canShare: typeof navigator.share === 'function',
    file: null,
    loadingFile: false,
    manualCopy: false,
    message: '',
    show() {
        this.message = '';
        this.manualCopy = false;
        this.$refs.dialog.showModal();
        void this.prepareFile();
    },
    async prepareFile() {
        const { pdfUrl, pdfName } = this.$root.dataset;
        if (!pdfUrl || this.file || this.loadingFile || !this.canShare || typeof navigator.canShare !== 'function') return;
        const probe = new File([], pdfName, { type: 'application/pdf' });
        if (!navigator.canShare({ files: [probe] })) return;
        this.loadingFile = true;
        try {
            const response = await fetch(pdfUrl);
            if (!response.ok || !response.headers.get('Content-Type')?.startsWith('application/pdf')) return;
            this.file = new File([await response.blob()], pdfName, { type: 'application/pdf' });
        } catch {
            // The download link is always available.
        } finally {
            this.loadingFile = false;
        }
    },
    async shareFile() {
        if (!this.file) return;
        try {
            await navigator.share({ files: [this.file], title: this.$root.dataset.shareName });
            void this.record('native_pdf');
        } catch (error) {
            if (error.name !== 'AbortError') this.message = this.$root.dataset.shareUnavailable;
        }
    },
    async shareText() {
        try {
            await navigator.share({ title: this.$root.dataset.shareName, text: this.$root.dataset.shareText });
            void this.record('native_text');
        } catch (error) {
            if (error.name !== 'AbortError') this.showManualCopy();
        }
    },
    async copyText() {
        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(this.$root.dataset.shareText);
            } else {
                // Local HTTP hosts may only support copying a selected text field.
                const field = this.$refs.manual;
                this.manualCopy = true;
                field.style.removeProperty('display');
                field.focus();
                field.select();
                if (!document.execCommand('copy')) throw new Error('copy unavailable');
                this.manualCopy = false;
                field.style.display = 'none';
                this.$refs.copyButton.focus();
            }
        } catch {
            this.showManualCopy();
            return;
        }
        this.message = this.$root.dataset.shareCopied;
        void this.record('copy_text');
    },
    showManualCopy() {
        this.manualCopy = true;
        this.message = this.$root.dataset.shareReady;
        this.$nextTick(() => { this.$refs.manual.focus(); this.$refs.manual.select(); });
    },
    async record(channel) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!token) return;
        try {
            await fetch(this.$root.dataset.shareUrl, {
                method: 'POST', keepalive: true,
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ channel }),
            });
        } catch {
            // Reporting must not affect the completed share.
        }
    },
});
