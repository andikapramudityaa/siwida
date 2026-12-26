import '@fontsource-variable/plus-jakarta-sans';
import '@fontsource-variable/fraunces';
import 'leaflet/dist/leaflet.css';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* -------------------------------------------------------------------------- */
/*  Theme toggle (light / dark)                                               */
/* -------------------------------------------------------------------------- */
const THEME_KEY = 'siwida-theme';
const themeRoot = document.documentElement;
const themeColorMeta = document.querySelector('meta[name="theme-color"]');
const themeButtons = document.querySelectorAll('[data-theme-toggle]');
const systemDarkQuery = window.matchMedia
    ? window.matchMedia('(prefers-color-scheme: dark)')
    : { matches: false };

const getStoredTheme = () => {
    try {
        const value = window.localStorage.getItem(THEME_KEY);

        return value === 'dark' || value === 'light' ? value : null;
    } catch (error) {
        return null;
    }
};

const updateThemeControls = (theme) => {
    const isDark = theme === 'dark';

    themeButtons.forEach((button) => {
        button.setAttribute('aria-pressed', String(isDark));
        button.setAttribute('aria-label', isDark ? 'Ganti tema ke mode terang' : 'Ganti tema ke mode gelap');
        button.setAttribute('title', isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap');
    });
};

const applyTheme = (theme, persist = false) => {
    const isDark = theme === 'dark';

    themeRoot.classList.toggle('dark', isDark);
    themeRoot.dataset.theme = theme;

    if (themeColorMeta) {
        themeColorMeta.setAttribute('content', isDark ? '#07140f' : '#0b2f24');
    }

    updateThemeControls(theme);

    if (persist) {
        try {
            window.localStorage.setItem(THEME_KEY, theme);
        } catch (error) {
            // Ignore storage failures so toggling still works for this page view.
        }
    }
};

updateThemeControls(themeRoot.classList.contains('dark') ? 'dark' : 'light');

themeButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const nextTheme = themeRoot.classList.contains('dark') ? 'light' : 'dark';

        applyTheme(nextTheme, true);
    });
});

systemDarkQuery.addEventListener?.('change', (event) => {
    if (getStoredTheme() === null) {
        applyTheme(event.matches ? 'dark' : 'light');
    }
});

window.addEventListener('storage', (event) => {
    if (event.key === THEME_KEY && (event.newValue === 'dark' || event.newValue === 'light')) {
        applyTheme(event.newValue);
    }
});

/* -------------------------------------------------------------------------- */
/*  Header scroll state                                                       */
/* -------------------------------------------------------------------------- */
const header = document.querySelector('[data-site-header]');

if (header) {
    const updateHeader = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
}

/* -------------------------------------------------------------------------- */
/*  Mobile account sheet                                                      */
/* -------------------------------------------------------------------------- */
const accountSheet = document.querySelector('[data-mobile-account-sheet]');
const accountToggle = document.querySelector('[data-mobile-account-toggle]');
const accountClose = document.querySelector('[data-mobile-account-close]');

const setAccountSheet = (open) => {
    if (!accountSheet) {
        return;
    }

    accountSheet.classList.toggle('is-open', open);
    accountSheet.setAttribute('aria-hidden', String(!open));
    accountToggle?.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('overflow-hidden', open);
};

accountToggle?.addEventListener('click', () => setAccountSheet(true));
accountClose?.addEventListener('click', () => setAccountSheet(false));

/* -------------------------------------------------------------------------- */
/*  Dropdowns & escape key                                                    */
/* -------------------------------------------------------------------------- */
document.addEventListener('click', (event) => {
    document.querySelectorAll('details[data-dropdown][open]').forEach((details) => {
        if (!details.contains(event.target)) {
            details.removeAttribute('open');
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setAccountSheet(false);
        document.querySelectorAll('details[data-dropdown][open]').forEach((details) => {
            details.removeAttribute('open');
        });
    }
});

/* -------------------------------------------------------------------------- */
/*  Scroll reveal                                                             */
/* -------------------------------------------------------------------------- */
const revealElements = document.querySelectorAll('[data-reveal]');

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else {
    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        {
            threshold: 0.08,
            rootMargin: '0px 0px -6% 0px',
        },
    );

    revealElements.forEach((element) => revealObserver.observe(element));
}

/* -------------------------------------------------------------------------- */
/*  Animated counters                                                         */
/* -------------------------------------------------------------------------- */
const animateCounter = (element) => {
    const target = Number(element.dataset.counter);
    const suffix = element.dataset.counterSuffix ?? '';

    if (!Number.isFinite(target)) {
        return;
    }

    if (prefersReducedMotion) {
        element.textContent = `${target}${suffix}`;
        return;
    }

    const duration = 900;
    let startTime = null;

    const tick = (timestamp) => {
        if (!startTime) {
            startTime = timestamp;
        }

        const progress = Math.min((timestamp - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = `${Math.round(target * eased)}${suffix}`;

        if (progress < 1) {
            requestAnimationFrame(tick);
        }
    };

    requestAnimationFrame(tick);
};

const counterElements = document.querySelectorAll('[data-counter]');

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    counterElements.forEach(animateCounter);
} else {
    const counterObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                animateCounter(entry.target);
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.4 },
    );

    counterElements.forEach((element) => counterObserver.observe(element));
}

/* -------------------------------------------------------------------------- */
/*  Flash alerts                                                              */
/* -------------------------------------------------------------------------- */
document.querySelectorAll('[data-flash]').forEach((flash) => {
    const dismiss = () => {
        flash.classList.add('opacity-0', '-translate-y-2');
        window.setTimeout(() => flash.remove(), 300);
    };

    flash.querySelector('[data-flash-close]')?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, 7000);
});

/* -------------------------------------------------------------------------- */
/*  Password visibility toggle                                                */
/* -------------------------------------------------------------------------- */
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle);

    if (!input) {
        return;
    }

    button.addEventListener('click', () => {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        button.classList.toggle('is-visible', isPassword);
        button.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.querySelector('[data-eye]')?.classList.toggle('hidden', isPassword);
        button.querySelector('[data-eye-off]')?.classList.toggle('hidden', !isPassword);
    });
});

/* -------------------------------------------------------------------------- */
/*  Image upload preview                                                      */
/* -------------------------------------------------------------------------- */
document.querySelectorAll('[data-upload-zone]').forEach((zone) => {
    const input = zone.querySelector('[data-image-input]');
    const preview = zone.querySelector('[data-image-preview]');
    const placeholder = zone.querySelector('[data-upload-placeholder]');
    const meta = zone.querySelector('[data-upload-meta]');

    if (!input) {
        return;
    }

    const showPreview = (file) => {
        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        const reader = new FileReader();

        reader.addEventListener('load', (event) => {
            if (preview) {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
            }

            placeholder?.classList.add('hidden');
            zone.classList.add('has-preview');

            if (meta) {
                const sizeInMb = (file.size / 1024 / 1024).toFixed(2);
                meta.textContent = `${file.name} · ${sizeInMb} MB`;
            }
        });

        reader.readAsDataURL(file);
    };

    input.addEventListener('change', () => showPreview(input.files?.[0]));

    ['dragenter', 'dragover'].forEach((eventName) => {
        zone.addEventListener(eventName, (event) => {
            event.preventDefault();
            zone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach((eventName) => {
        zone.addEventListener(eventName, (event) => {
            event.preventDefault();
            zone.classList.remove('is-dragover');
        });
    });

    zone.addEventListener('drop', (event) => {
        const files = event.dataTransfer?.files;

        if (!files?.length) {
            return;
        }

        input.files = files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
});

/* -------------------------------------------------------------------------- */
/*  Back to top                                                               */
/* -------------------------------------------------------------------------- */
const backToTop = document.querySelector('[data-back-to-top]');

if (backToTop) {
    const updateBackToTop = () => {
        backToTop.dataset.visible = String(window.scrollY > 480);
    };

    updateBackToTop();
    window.addEventListener('scroll', updateBackToTop, { passive: true });

    backToTop.addEventListener('click', (event) => {
        event.preventDefault();
        window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });
}

/* -------------------------------------------------------------------------- */
/*  Tourism map (Leaflet, loaded on demand)                                   */
/* -------------------------------------------------------------------------- */
const mapElement = document.querySelector('[data-tourism-map]');

if (mapElement) {
    import('leaflet')
        .then((module) => {
            const L = module.default ?? module;
            const lat = Number(mapElement.dataset.lat);
            const lng = Number(mapElement.dataset.lng);
            const name = mapElement.dataset.name ?? 'Destinasi wisata';
            const village = mapElement.dataset.village ?? 'Leuwiliang';
            const fee = mapElement.dataset.fee ?? '';

            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                return;
            }

            const map = L.map(mapElement, {
                center: [lat, lng],
                zoom: 14,
                minZoom: 11,
                scrollWheelZoom: false,
                zoomControl: false,
            });

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            }).addTo(map);

            const markerIcon = L.divIcon({
                className: 'tourism-map-marker',
                html: `
                    <span class="tourism-map-pin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                `,
                iconSize: [48, 48],
                iconAnchor: [24, 24],
                popupAnchor: [0, -26],
            });

            const marker = L.marker([lat, lng], { icon: markerIcon }).addTo(map);

            const popup = document.createElement('div');
            popup.className = 'min-w-[190px]';

            const title = document.createElement('p');
            title.className = 'font-display text-base font-semibold text-forest-950';
            title.textContent = name;

            const meta = document.createElement('p');
            meta.className = 'mt-0.5 text-xs text-muted';
            meta.textContent = fee ? `Desa ${village} · Rp${fee}` : `Desa ${village}`;

            const link = document.createElement('a');
            link.className = 'mt-2 inline-block text-xs font-bold text-forest-600';
            link.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${name}, ${village}, Bogor`)}`;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.textContent = 'Buka di Google Maps →';

            popup.append(title, meta, link);

            marker.bindPopup(popup, { closeButton: false }).openPopup();
            map.on('click', () => map.scrollWheelZoom.enable());
        })
        .catch(() => {
            // Keep the map container's fallback content when Leaflet fails to load.
        });
}
