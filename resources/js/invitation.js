/*
 * Public invitation runtime. Kept intentionally small:
 *  - Alpine.js for interactivity (cover, music, countdown, RSVP, wishes)
 *  - GSAP + ScrollTrigger and the template's own animations.js are code-split and loaded
 *    lazily *only* when the user has not requested reduced motion, after the page is idle.
 * Everything is progressive enhancement: the server-rendered HTML is fully readable without JS.
 */
import Alpine from 'alpinejs';

const templateAnimations = import.meta.glob('../views/components/invitation/*/animations.js');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ------------------------------------------------------------------ CSRF for cacheable pages
// Public pages are edge-cacheable and therefore session-less; a fresh token is fetched on demand.
let tokenPromise = null;
function csrfToken() {
    tokenPromise ??= fetch('/csrf-token', { credentials: 'same-origin', headers: { Accept: 'application/json' }, cache: 'no-store' })
        .then((r) => r.json())
        .then((j) => j.token)
        .catch((e) => { tokenPromise = null; throw e; });
    return tokenPromise;
}

async function postForm(form, retry = true) {
    const token = await csrfToken();
    const body = new FormData(form);
    body.set('_token', token);
    const res = await fetch(form.action, {
        method: 'POST',
        body,
        credentials: 'same-origin',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (res.status === 419 && retry) {
        tokenPromise = null;
        return postForm(form, false);
    }
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const first = data.errors ? Object.values(data.errors)[0]?.[0] : null;
        const msg = res.status === 429 ? 'Terlalu banyak percobaan. Coba lagi sebentar lagi.' : (first || data.message || 'Gagal mengirim, coba lagi.');
        throw new Error(msg);
    }
    return data;
}

// ------------------------------------------------------------------ animations (lazy)
let animationsLoaded = false;
async function loadAnimations() {
    if (animationsLoaded || reduceMotion) return;
    animationsLoaded = true;
    const key = document.body.dataset.template;
    const loader = templateAnimations[`../views/components/invitation/${key}/animations.js`];
    const [{ gsap }, { ScrollTrigger }, mod] = await Promise.all([
        import('gsap'),
        import('gsap/ScrollTrigger'),
        loader ? loader() : Promise.resolve(null),
    ]);
    gsap.registerPlugin(ScrollTrigger);

    const reveal = (opts = {}) => {
        gsap.utils.toArray('[data-animate]').forEach((el) => {
            const type = el.dataset.animate;
            const from = { opacity: 0 };
            if (type === 'slide-left') from.x = -40;
            else if (type === 'slide-right') from.x = 40;
            else if (type === 'zoom') from.scale = 0.92;
            else from.y = opts.y ?? 30;
            gsap.from(el, {
                ...from,
                duration: opts.duration ?? 1,
                ease: opts.ease ?? 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 90%', once: true },
            });
        });
    };

    if (mod?.default) mod.default({ gsap, ScrollTrigger, reveal, root: document });
    else reveal();
    window.__invScrollTrigger = ScrollTrigger;
}

function whenIdle(cb) {
    const run = () => ('requestIdleCallback' in window ? requestIdleCallback(cb, { timeout: 2500 }) : setTimeout(cb, 600));
    if (document.readyState === 'complete') run();
    else window.addEventListener('load', run, { once: true });
}

// ------------------------------------------------------------------ Alpine components
Alpine.data('invitation', (cfg = {}) => ({
    opened: false,
    locked: false,
    playing: false,

    init() {
        const openKey = `inv-open:${location.pathname}`;
        // In editor preview / catalog preview remember "opened" so live refreshes don't re-show the cover.
        if (cfg.mode !== 'public' && sessionStorage.getItem(openKey)) {
            this.opened = true;
            const y = Number(sessionStorage.getItem(`inv-scroll:${location.pathname}`) || 0);
            requestAnimationFrame(() => window.scrollTo(0, y));
            window.addEventListener('scroll', () => sessionStorage.setItem(`inv-scroll:${location.pathname}`, String(window.scrollY)), { passive: true });
            whenIdle(() => loadAnimations());
        } else {
            this.locked = true;
        }

        if (cfg.mode === 'public' && cfg.viewUrl) {
            whenIdle(() => {
                const body = new FormData();
                if (cfg.guest) body.set('to', cfg.guest);
                navigator.sendBeacon?.(cfg.viewUrl, body);
            });
        }
    },

    open() {
        this.opened = true;
        this.locked = false;
        sessionStorage.setItem(`inv-open:${location.pathname}`, '1');
        this.playMusic();
        loadAnimations().then(() => window.__invScrollTrigger?.refresh());
        document.getElementById('main')?.focus({ preventScroll: true });
    },

    playMusic() {
        const audio = this.$refs.audio;
        if (!audio) return;
        audio.play().then(() => { this.playing = true; }).catch(() => { this.playing = false; });
    },

    toggleMusic() {
        const audio = this.$refs.audio;
        if (!audio) return;
        if (audio.paused) this.playMusic();
        else { audio.pause(); this.playing = false; }
    },
}));

Alpine.data('countdown', (iso) => ({
    d: '0', h: '0', m: '0', s: '0', timer: null,
    init() {
        const target = new Date(iso).getTime();
        const pad = (n) => String(n).padStart(2, '0');
        const tick = () => {
            const diff = Math.max(0, target - Date.now());
            this.d = String(Math.floor(diff / 864e5));
            this.h = pad(Math.floor((diff % 864e5) / 36e5));
            this.m = pad(Math.floor((diff % 36e5) / 6e4));
            this.s = pad(Math.floor((diff % 6e4) / 1e3));
            if (diff === 0) clearInterval(this.timer);
        };
        tick();
        this.timer = setInterval(tick, 1000);
    },
    destroy() { clearInterval(this.timer); },
}));

const previewNotice = 'Ini mode pratinjau — formulir tidak dikirim.';

Alpine.data('rsvpForm', ({ interactive }) => ({
    attendance: 'yes', busy: false, message: '', error: '',
    async submit(form) {
        this.message = ''; this.error = '';
        if (!interactive) { this.message = previewNotice; return; }
        this.busy = true;
        try {
            const data = await postForm(form);
            this.message = data.message;
        } catch (e) {
            this.error = e.message;
        } finally {
            this.busy = false;
        }
    },
}));

Alpine.data('wishes', ({ interactive, listUrl, hasMore }) => ({
    busy: false, loading: false, message: '', error: '', added: [], more: [], page: 1, hasMore,
    async submit(form) {
        this.message = ''; this.error = '';
        if (!interactive) { this.message = previewNotice; return; }
        this.busy = true;
        try {
            const data = await postForm(form);
            this.message = data.message;
            if (data.wish) this.added.unshift(data.wish);
            this.$refs.message.value = '';
        } catch (e) {
            this.error = e.message;
        } finally {
            this.busy = false;
        }
    },
    async loadMore() {
        if (!listUrl) return;
        this.loading = true;
        try {
            const res = await fetch(`${listUrl}?page=${this.page + 1}`, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            this.page += 1;
            this.more.push(...data.data);
            this.hasMore = data.has_more;
        } finally {
            this.loading = false;
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
