#!/usr/bin/env node
/**
 * Captures the Siwida homepage in light and dark mode, then builds the
 * diagonal light/dark showcase image used in the README.
 *
 * Prerequisites:
 *   - App running with demo data (default http://localhost:8000)
 *   - Playwright Chromium installed (`npx playwright install chromium`)
 *   - ImageMagick 7 (`magick`) available on PATH
 *
 * Usage:
 *   npm run screenshots:showcase
 *   BASE_URL=http://localhost:8000 npm run screenshots:showcase
 */
import { execFileSync } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync, statSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const BASE_URL = (process.env.BASE_URL || 'http://localhost:8000').replace(/\/+$/, '');
const SCREENSHOT_DIR = path.join(ROOT, 'docs', 'screenshots');
const LIGHT_PATH = path.join(SCREENSHOT_DIR, 'beranda-light.png');
const DARK_PATH = path.join(SCREENSHOT_DIR, 'beranda-dark.png');
const COMPOSITE_PATH = path.join(SCREENSHOT_DIR, 'beranda-light-dark.webp');

const VIEWPORT = { width: 1440, height: 960 };
const MAX_WEBP_BYTES = 250_000;
const THEME_KEY = 'siwida-theme';
const THEME_COLOR_DARK = '#07140f';
const THEME_COLOR_LIGHT = '#0b2f24';

/* Diagonal seam: top edge at 72% width, bottom edge at 48% width. */
const SEAM_TOP_X = VIEWPORT.width * 0.72; // 1036.8
const SEAM_BOTTOM_X = VIEWPORT.width * 0.48; // 691.2
const SEAM_COLOR = '#22996f'; // forest-500: >= 3:1 contrast on both cream and dark surfaces
const SEAM_WIDTH = 2;

const CAPTURE_CSS = `
    *, *::before, *::after {
        animation: none !important;
        transition: none !important;
        caret-color: transparent !important;
        scroll-behavior: auto !important;
    }
    [data-reveal] {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
    }
    html {
        scrollbar-width: none !important;
    }
    html::-webkit-scrollbar,
    body::-webkit-scrollbar,
    *::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    :focus,
    :focus-visible {
        outline: none !important;
    }
    [role="tooltip"],
    .leaflet-tooltip,
    [data-flash] {
        display: none !important;
    }
`;

const log = (message) => console.log(`[showcase] ${message}`);

const assert = (condition, message) => {
    if (!condition) {
        throw new Error(message);
    }
};

const identify = (file) => {
    const output = execFileSync('magick', ['identify', '-format', '%w %h %m', file], {
        encoding: 'utf8',
    }).trim();

    const [width, height, format] = output.split(' ');
    return { width: Number(width), height: Number(height), format };
};

const settlePage = async (page) => {
    await page.evaluate(async () => {
        await document.fonts.ready;
        await Promise.all(
            Array.from(document.images)
                .filter((image) => !image.complete)
                .map(
                    (image) =>
                        new Promise((resolve) => {
                            image.addEventListener('load', resolve, { once: true });
                            image.addEventListener('error', resolve, { once: true });
                        }),
                ),
        );
        window.scrollTo(0, 0);
    });
    await page.waitForLoadState('networkidle');
    await page.mouse.move(VIEWPORT.width - 1, VIEWPORT.height - 1);
    await page.evaluate(() => {
        window.scrollTo(0, 0);
        if (document.activeElement instanceof HTMLElement) {
            document.activeElement.blur();
        }
    });
    await page.waitForTimeout(150);
};

const captureHomepage = async (browser) => {
    log(`Opening ${BASE_URL}/ in light mode (1440x960)`);

    const context = await browser.newContext({
        viewport: VIEWPORT,
        deviceScaleFactor: 1,
        colorScheme: 'light',
        reducedMotion: 'reduce',
        locale: 'id-ID',
    });
    const page = await context.newPage();
    const consoleErrors = [];
    const pageErrors = [];
    page.on('console', (message) => {
        if (message.type() === 'error') {
            consoleErrors.push(message.text());
        }
    });
    page.on('pageerror', (error) => pageErrors.push(String(error)));

    const response = await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    assert(response && response.ok(), `Homepage returned HTTP ${response?.status() ?? 'no response'}`);
    await page.addStyleTag({ content: CAPTURE_CSS });
    await settlePage(page);

    // Fresh visit with prefers-color-scheme: light should render the light theme.
    const initialTheme = await page.evaluate(() => ({
        dark: document.documentElement.classList.contains('dark'),
        stored: window.localStorage.getItem('siwida-theme'),
        themeColor: document.querySelector('meta[name="theme-color"]')?.getAttribute('content'),
    }));
    assert(!initialTheme.dark, 'Expected light theme on first visit with prefers-color-scheme: light.');
    assert(initialTheme.themeColor === THEME_COLOR_LIGHT, 'Unexpected light theme-color meta value.');

    await page.screenshot({
        path: LIGHT_PATH,
        animations: 'disabled',
        caret: 'hide',
        fullPage: false,
    });
    log(`Saved ${path.relative(ROOT, LIGHT_PATH)}`);

    // Toggle via the real header control, without reloading or changing data.
    const toggle = page.locator('[data-theme-toggle]:visible').first();
    assert((await toggle.count()) === 1, 'Theme toggle is not visible in the desktop header.');
    assert((await toggle.getAttribute('aria-label'))?.includes('mode gelap'), 'Unexpected initial toggle label.');

    await page.evaluate(() => {
        window.__siwidaShowcaseToken = 'no-reload';
    });
    await toggle.click();
    await page.waitForFunction(() => document.documentElement.classList.contains('dark'));
    await settlePage(page);

    const darkState = await page.evaluate(() => ({
        token: window.__siwidaShowcaseToken,
        dark: document.documentElement.classList.contains('dark'),
        stored: window.localStorage.getItem('siwida-theme'),
        themeColor: document.querySelector('meta[name="theme-color"]')?.getAttribute('content'),
        pressed: document.querySelector('[data-theme-toggle]:not(.lg\\:hidden)')?.getAttribute('aria-pressed'),
        label: document.querySelector('[data-theme-toggle]:not(.lg\\:hidden)')?.getAttribute('aria-label'),
    }));
    assert(darkState.token === 'no-reload', 'Theme toggle triggered a page reload.');
    assert(darkState.dark && darkState.stored === 'dark', 'Theme toggle did not persist dark mode.');
    assert(darkState.themeColor === THEME_COLOR_DARK, 'Unexpected dark theme-color meta value.');
    assert(darkState.pressed === 'true', 'Dark mode toggle did not update aria-pressed.');
    assert(darkState.label?.includes('mode terang'), 'Dark mode toggle did not update its aria-label.');

    await page.screenshot({
        path: DARK_PATH,
        animations: 'disabled',
        caret: 'hide',
        fullPage: false,
    });
    log(`Saved ${path.relative(ROOT, DARK_PATH)}`);

    assert(consoleErrors.length === 0, `Console errors on homepage: ${consoleErrors.join(' | ')}`);
    assert(pageErrors.length === 0, `Page errors on homepage: ${pageErrors.join(' | ')}`);

    await context.close();
};

const verifyFirstVisitPreferences = async (browser) => {
    log('Checking prefers-color-scheme behavior on first visit');

    // First visit with prefers-color-scheme: dark and no stored preference -> dark.
    const darkContext = await browser.newContext({
        viewport: VIEWPORT,
        deviceScaleFactor: 1,
        colorScheme: 'dark',
        reducedMotion: 'reduce',
    });
    const darkPage = await darkContext.newPage();
    await darkPage.goto(`${BASE_URL}/`, { waitUntil: 'domcontentloaded' });
    const darkFirstVisit = await darkPage.evaluate(() => ({
        dark: document.documentElement.classList.contains('dark'),
        stored: window.localStorage.getItem('siwida-theme'),
        themeColor: document.querySelector('meta[name="theme-color"]')?.getAttribute('content'),
    }));
    assert(darkFirstVisit.dark, 'Expected dark theme on first visit with prefers-color-scheme: dark.');
    assert(darkFirstVisit.stored === null, 'First visit should not persist a theme preference before toggling.');
    assert(darkFirstVisit.themeColor === THEME_COLOR_DARK, 'Expected dark theme-color for prefers-color-scheme: dark.');

    // Toggling once should persist the explicit choice.
    await darkPage.locator('[data-theme-toggle]:visible').first().click();
    await darkPage.waitForFunction(() => !document.documentElement.classList.contains('dark'));
    assert(
        (await darkPage.evaluate(() => window.localStorage.getItem('siwida-theme'))) === 'light',
        'Expected toggle from system dark to persist light mode.',
    );
    await darkContext.close();

    // First visit with prefers-color-scheme: light -> light, and not persisted.
    const lightContext = await browser.newContext({
        viewport: VIEWPORT,
        deviceScaleFactor: 1,
        colorScheme: 'light',
        reducedMotion: 'reduce',
    });
    const lightPage = await lightContext.newPage();
    await lightPage.goto(`${BASE_URL}/`, { waitUntil: 'domcontentloaded' });
    const lightFirstVisit = await lightPage.evaluate(() => ({
        dark: document.documentElement.classList.contains('dark'),
        stored: window.localStorage.getItem('siwida-theme'),
    }));
    assert(!lightFirstVisit.dark, 'Expected light theme on first visit with prefers-color-scheme: light.');
    assert(lightFirstVisit.stored === null, 'First visit should not persist a theme preference before toggling.');
    await lightContext.close();
};

const buildComposite = async (browser, workDir) => {
    log('Building diagonal light/dark composite');

    const lightUri = `data:image/png;base64,${readFileSync(LIGHT_PATH).toString('base64')}`;
    const darkUri = `data:image/png;base64,${readFileSync(DARK_PATH).toString('base64')}`;
    const darkPolygon = `polygon(0px 0px, ${SEAM_TOP_X}px 0px, ${SEAM_BOTTOM_X}px ${VIEWPORT.height}px, 0px ${VIEWPORT.height}px)`;

    const context = await browser.newContext({
        viewport: VIEWPORT,
        deviceScaleFactor: 1,
    });
    const page = await context.newPage();
    await page.setContent(
        `<!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8" />
            <style>
                html, body {
                    margin: 0;
                    padding: 0;
                    width: ${VIEWPORT.width}px;
                    height: ${VIEWPORT.height}px;
                    overflow: hidden;
                    background: #f7f3e8;
                }
                img, svg {
                    position: absolute;
                    inset: 0;
                    width: ${VIEWPORT.width}px;
                    height: ${VIEWPORT.height}px;
                    display: block;
                }
                #light {
                    object-fit: cover;
                }
                #dark {
                    object-fit: cover;
                    clip-path: ${darkPolygon};
                }
            </style>
        </head>
        <body>
            <img id="light" src="${lightUri}" alt="" />
            <img id="dark" src="${darkUri}" alt="" />
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${VIEWPORT.width} ${VIEWPORT.height}" aria-hidden="true">
                <line
                    x1="${SEAM_TOP_X}"
                    y1="0"
                    x2="${SEAM_BOTTOM_X}"
                    y2="${VIEWPORT.height}"
                    stroke="${SEAM_COLOR}"
                    stroke-width="${SEAM_WIDTH}"
                    stroke-linecap="butt"
                    shape-rendering="geometricPrecision"
                />
            </svg>
        </body>
        </html>`,
        { waitUntil: 'load' },
    );
    await page.evaluate(async () => {
        await Promise.all(
            Array.from(document.images).map(
                (image) =>
                    new Promise((resolve, reject) => {
                        if (image.complete && image.naturalWidth > 0) {
                            resolve();
                            return;
                        }
                        image.addEventListener('load', resolve, { once: true });
                        image.addEventListener('error', () => reject(new Error('Composite image failed to load.')), {
                            once: true,
                        });
                    }),
            ),
        );
        await document.fonts.ready;
    });

    const compositePng = path.join(workDir, 'beranda-light-dark.png');
    await page.screenshot({ path: compositePng, animations: 'disabled', caret: 'hide' });
    await context.close();

    // Convert to WebP, stepping quality down until the file is under 250 KB.
    for (let quality = 88; quality >= 56; quality -= 4) {
        execFileSync(
            'magick',
            [
                compositePng,
                '-strip',
                '-quality',
                String(quality),
                '-define',
                'webp:method=6',
                '-define',
                'webp:alpha-quality=100',
                `webp:${COMPOSITE_PATH}`,
            ],
            { stdio: 'pipe' },
        );

        if (statSync(COMPOSITE_PATH).size <= MAX_WEBP_BYTES) {
            log(`WebP encoded at quality ${quality}`);
            break;
        }
    }

    // Also verify the WebP itself decodes at the exact target dimensions.
    const webpInfo = identify(COMPOSITE_PATH);
    assert(
        webpInfo.width === VIEWPORT.width && webpInfo.height === VIEWPORT.height && webpInfo.format === 'WEBP',
        `Unexpected composite output: ${webpInfo.width}x${webpInfo.height} ${webpInfo.format}`,
    );

    return webpInfo;
};

const main = async () => {
    assert(existsSync(SCREENSHOT_DIR), `Missing screenshot directory: ${SCREENSHOT_DIR}`);

    try {
        execFileSync('magick', ['-version'], { stdio: 'ignore' });
    } catch (error) {
        throw new Error('ImageMagick 7 (`magick`) is required on PATH to encode and verify the WebP composite.');
    }

    try {
        const response = await fetch(`${BASE_URL}/`);
        assert(response.ok, `GET ${BASE_URL}/ returned HTTP ${response.status}`);
    } catch (error) {
        throw new Error(
            `Siwida is not reachable at ${BASE_URL}. Start it first (for example: podman compose up -d) and retry. ${error.message}`,
        );
    }

    const workDir = mkdtempSync(path.join(os.tmpdir(), 'siwida-showcase-'));
    const browser = await chromium.launch();

    try {
        await captureHomepage(browser);
        await verifyFirstVisitPreferences(browser);

        for (const [label, file] of [
            ['light', LIGHT_PATH],
            ['dark', DARK_PATH],
        ]) {
            const info = identify(file);
            assert(
                info.width === VIEWPORT.width && info.height === VIEWPORT.height && info.format === 'PNG',
                `Unexpected ${label} capture: ${info.width}x${info.height} ${info.format}`,
            );
            assert(info.format === 'PNG' && statSync(file).size > 0, `${label} capture is empty.`);
        }

        const webpInfo = await buildComposite(browser, workDir);
        const rawBytes = statSync(COMPOSITE_PATH).size;
        assert(rawBytes <= MAX_WEBP_BYTES, `Composite WebP is ${rawBytes} bytes (limit ${MAX_WEBP_BYTES}).`);

        log('Done');
        log(`light: ${path.relative(ROOT, LIGHT_PATH)} (${VIEWPORT.width}x${VIEWPORT.height}, ${statSync(LIGHT_PATH).size} bytes)`);
        log(`dark:  ${path.relative(ROOT, DARK_PATH)} (${VIEWPORT.width}x${VIEWPORT.height}, ${statSync(DARK_PATH).size} bytes)`);
        log(
            `webp:  ${path.relative(ROOT, COMPOSITE_PATH)} (${webpInfo.width}x${webpInfo.height}, ${rawBytes} bytes, ${(rawBytes / 1024).toFixed(1)} KB)`,
        );
    } finally {
        await browser.close();
        rmSync(workDir, { recursive: true, force: true });
    }
};

main().catch((error) => {
    console.error(`[showcase] Failed: ${error.message}`);
    process.exitCode = 1;
});
