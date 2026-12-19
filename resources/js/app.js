class LaravelUploadAdapter {
    constructor(loader, uploadUrl, csrfToken) {
        this.loader = loader;
        this.uploadUrl = uploadUrl;
        this.csrfToken = csrfToken;
        this.controller = new AbortController();
    }

    async upload() {
        const file = await this.loader.file;
        const data = new FormData();
        data.append('upload', file);

        const response = await fetch(this.uploadUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': this.csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: data,
            signal: this.controller.signal,
        });

        const payload = await response.json();

        if (!response.ok || !payload.url) {
            const errorMsg = payload?.errors?.upload?.[0] || payload?.message || 'Image upload failed.';
            throw new Error(errorMsg);
        }

        return {
            default: payload.url,
        };
    }

    abort() {
        this.controller.abort();
    }
}

function createLaravelUploadPlugin(uploadUrl, csrfToken) {
    return function LaravelUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new LaravelUploadAdapter(loader, uploadUrl, csrfToken);
        };
    };
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

async function initRichTextEditors() {
    const editors = document.querySelectorAll('textarea[data-ckeditor]');
    if (editors.length === 0) {
        return;
    }

    const { default: ClassicEditor } = await import('@ckeditor/ckeditor5-build-classic');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const uploadUrl = document.querySelector('meta[name="editor-upload-url"]')?.getAttribute('content') || '/admin/editor-upload';

    for (const textarea of editors) {
        textarea.removeAttribute('required');

        try {
            const instance = await ClassicEditor.create(textarea, {
                extraPlugins: [createLaravelUploadPlugin(uploadUrl, csrfToken)],
                toolbar: [
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    'link',
                    'uploadImage',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'blockQuote',
                    'insertTable',
                    'mediaEmbed',
                    '|',
                    'undo',
                    'redo',
                ],
            });

            const form = textarea.closest('form');
            if (form) {
                form.addEventListener('submit', () => {
                    textarea.value = instance.getData();
                });
            }
        } catch (error) {
            console.error('CKEditor initialization failed:', error);
        }
    }
}

function createPinMarkerIcon(L) {
    const svg = `
        <div style="display:flex;flex-direction:column;align-items:center;filter:drop-shadow(0 6px 12px rgba(18,47,42,0.38));">
            <div style="width:40px;height:40px;border-radius:9999px;background:#1A685B;border:3px solid #FFAC00;display:flex;align-items:center;justify-content:center;color:#FFFFFF;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <circle cx="12" cy="11" r="2.5" fill="#FFAC00" stroke="none"/>
                </svg>
            </div>
            <div style="width:0;height:0;border-left:7px solid transparent;border-right:7px solid transparent;border-top:9px solid #FFAC00;margin-top:-2px;"></div>
        </div>
    `;

    return L.divIcon({
        html: svg,
        className: 'bpt-custom-map-pin',
        iconSize: [40, 48],
        iconAnchor: [20, 47],
        popupAnchor: [0, -42],
    });
}

function bindMapModeTabs(widget, getMapInstance) {
    const tabs = widget.querySelectorAll('[data-map-tab]');
    const interactivePane = widget.querySelector('[data-map-pane="interactive"]');
    const googlePane = widget.querySelector('[data-map-pane="google"]');
    const iframe = widget.querySelector('[data-map-iframe]');

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const targetMode = tab.getAttribute('data-map-tab');
            const isGoogle = targetMode === 'google';

            tabs.forEach((btn) => {
                const active = btn === tab;
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                btn.classList.toggle('bg-[#122F2A]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('text-[#122F2A]', !active);
                btn.classList.toggle('hover:bg-slate-100', !active);
            });

            if (isGoogle) {
                interactivePane?.classList.add('hidden');
                googlePane?.classList.remove('hidden');
                if (iframe && !iframe.getAttribute('src') && iframe.dataset.src) {
                    iframe.setAttribute('src', iframe.dataset.src);
                }
            } else {
                googlePane?.classList.add('hidden');
                interactivePane?.classList.remove('hidden');
                const mapInstance = getMapInstance();
                if (mapInstance) {
                    setTimeout(() => mapInstance.invalidateSize(), 60);
                }
            }
        });
    });
}

async function mountSingleOfficeMap(el) {
    if (el.dataset.mapInitialized === 'true') {
        return null;
    }
    el.dataset.mapInitialized = 'true';

    await import('leaflet/dist/leaflet.css');
    const leafletModule = await import('leaflet');
    const L = leafletModule.default || leafletModule;

    const lat = Number.parseFloat(el.dataset.lat || '25.59626');
    const lng = Number.parseFloat(el.dataset.lng || '85.14129');
    const zoom = Number.parseInt(el.dataset.zoom || '15', 10);
    const siteName = escapeHtml(el.dataset.siteName || 'Bihar Private Detective Agency');
    const address = escapeHtml(el.dataset.address || 'Shakim Niwas, Khasmahal, Mithapur, Patna, Bihar 800020');
    const directionsUrl = el.dataset.directionsUrl || 'https://www.google.com/maps';

    const map = L.map(el, {
        center: [lat, lng],
        zoom,
        zoomControl: false,
        scrollWheelZoom: false,
    });

    L.control.zoom({ position: 'topleft' }).addTo(map);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const popupHtml = `
        <div style="min-width:205px;font-family:var(--font-sans),sans-serif;line-height:1.4;">
            <div style="font-weight:800;color:#122F2A;font-size:13px;margin-bottom:3px;">${siteName}</div>
            <div style="color:#475569;font-size:11.5px;margin-bottom:8px;">${address}</div>
            <a href="${encodeURI(directionsUrl)}" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:4px;font-size:11.5px;font-weight:700;color:#1A685B;text-decoration:none;">
                Open in Google Maps &nearr;
            </a>
        </div>
    `;

    const marker = L.marker([lat, lng], {
        icon: createPinMarkerIcon(L),
        title: el.dataset.siteName || 'Bihar Private Detective Agency',
    }).addTo(map);

    marker.bindPopup(popupHtml, { maxWidth: 250, offset: [0, -6] }).openPopup();

    if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(() => map.invalidateSize());
        observer.observe(el);
    }

    return map;
}

function initOfficeMaps() {
    const widgets = document.querySelectorAll('[data-map-widget]');
    if (widgets.length === 0) {
        return;
    }

    widgets.forEach((widget) => {
        const el = widget.querySelector('[data-office-map]');
        if (!el) {
            return;
        }

        let mapInstance = null;
        const ensureMounted = async () => {
            if (!mapInstance) {
                mapInstance = await mountSingleOfficeMap(el);
            }
        };

        bindMapModeTabs(widget, () => mapInstance);

        widget.querySelector('[data-map-tab="interactive"]')?.addEventListener('click', () => {
            void ensureMounted();
        });

        if (window.location.hash === '#office-map' || typeof IntersectionObserver === 'undefined') {
            void ensureMounted();
            return;
        }

        const io = new IntersectionObserver(
            (entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    io.disconnect();
                    void ensureMounted();
                }
            },
            { rootMargin: '450px 0px' },
        );
        io.observe(widget);
    });
}

function initMobileDrawer() {
    const menuBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('mobile-menu-close');
    const drawer = document.getElementById('mobile-nav-drawer');
    const backdrop = document.getElementById('mobile-nav-backdrop');
    const iconOpen = document.getElementById('mobile-menu-icon-open');
    const iconClose = document.getElementById('mobile-menu-icon-close');

    if (!menuBtn || !drawer || !backdrop) {
        return;
    }

    const setDrawerOpen = (open) => {
        menuBtn.setAttribute('aria-expanded', String(open));
        drawer.classList.toggle('translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    menuBtn.addEventListener('click', () => {
        const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
        setDrawerOpen(!isOpen);
    });
    closeBtn?.addEventListener('click', () => setDrawerOpen(false));
    backdrop.addEventListener('click', () => setDrawerOpen(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setDrawerOpen(false);
        }
    });
}

function initLeadForm() {
    const form = document.getElementById('conversion-lead-form');
    const statusBox = document.getElementById('lead-ajax-status');
    const submitBtn = document.getElementById('lead-submit-btn');

    if (!form || !statusBox || !submitBtn) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Submitting securely...';
        statusBox.className = 'mb-4 hidden rounded-2xl px-4 py-3 text-sm font-medium';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });
            const data = await response.json();
            if (!response.ok) {
                const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Please check your inputs.');
                statusBox.textContent = firstError;
                statusBox.className = 'mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700';
            } else {
                form.reset();
                statusBox.textContent = data.message || 'Thank you! Your confidential inquiry has been received.';
                statusBox.className = 'mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800';
            }
        } catch {
            form.submit();
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

function initAdVisitorVerification() {
    const adClickId = document.querySelector('meta[name="ad-click-id"]')?.getAttribute('content');
    const verifyUrl = document.querySelector('meta[name="ad-verify-url"]')?.getAttribute('content');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (!adClickId || !verifyUrl) {
        return;
    }

    let sent = false;
    const sendSignal = (payload) => {
        if (sent) {
            return;
        }
        sent = true;

        void fetch(verifyUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                ad_click_id: Number.parseInt(adClickId, 10),
                ...payload,
            }),
            keepalive: true,
        }).catch(() => {});
    };

    if (navigator.webdriver === true) {
        sendSignal({ webdriver: true, human: false });
        return;
    }

    const markHuman = () => sendSignal({ webdriver: false, human: true });
    ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach((evt) => {
        window.addEventListener(evt, markHuman, { passive: true, once: true });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileDrawer();
    initLeadForm();
    initOfficeMaps();
    initAdVisitorVerification();
    void initRichTextEditors();
});
