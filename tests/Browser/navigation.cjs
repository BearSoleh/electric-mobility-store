// Run against the isolated QA server. Supply Playwright through NODE_PATH.
const { test } = require('node:test');
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const baseURL = process.env.QA_BASE_URL || 'http://127.0.0.1:8001';
assert.equal(new URL(baseURL).hostname, '127.0.0.1', 'Use a local QA server');

test('header overlays the hero only at the top and stays clear of Compare', async () => {
    const browser = await chromium.launch({ channel: 'chrome', headless: true });
    try {
        const page = await browser.newPage({ reducedMotion: 'reduce' });
        const header = page.locator('.site-header');
        const checkHeader = async (background) => {
            await page.waitForFunction(expected => {
                const element = document.querySelector('.site-header');
                return getComputedStyle(element).backgroundColor === expected;
            }, background, { timeout: 3000 });
            assert.equal((await header.boundingBox()).y, 0);
            const colors = await header.locator('.site-nav a, .header-icon, .menu-toggle, .header-cta')
                .evaluateAll(items => items.map(item => getComputedStyle(item).color));
            assert.ok(colors.every(color => color === 'rgb(255, 255, 255)'));
        };
        for (const width of [390, 1440]) {
            await page.setViewportSize({ width, height: 800 });
            await page.goto(baseURL);
            await checkHeader('rgba(0, 0, 0, 0)');
            assert.equal((await page.locator('.hero').boundingBox()).y, 0);
            await page.evaluate(() => window.scrollTo(0, 1));
            await checkHeader('rgb(0, 0, 0)');
            if (width <= 900) await page.locator('[data-menu-toggle]').click();
            await header.getByRole('link', { name: 'Compare' }).click();
            await page.waitForURL('**/#compare');
            await checkHeader('rgb(0, 0, 0)');
            const title = await page.locator('#compare-title').boundingBox();
            assert.ok(title.y >= (await header.boundingBox()).height && title.y < 800);
            await page.evaluate(() => window.scrollTo(0, 0));
            await checkHeader('rgba(0, 0, 0, 0)');
            await page.goto(new URL('/shop', baseURL).href);
            await checkHeader('rgb(0, 0, 0)');
        }
    } finally {
        await browser.close();
    }
});

async function assertFallbackLayout(page, navigation) {
    const headerBox = await page.locator('.site-header').boundingBox();
    const mainBox = await page.locator('main').boundingBox();
    const navigationBox = await navigation.boundingBox();
    assert.ok(headerBox && mainBox && navigationBox, 'Header, navigation and main content are visible');
    assert.ok(headerBox.y + headerBox.height <= mainBox.y + 1, 'Header stays above page content');
    assert.ok(navigationBox.y + navigationBox.height <= mainBox.y + 1, 'Fallback navigation stays above page content');
}

for (const javaScriptEnabled of [false, true]) {
    test(`storefront navigation remains usable with JavaScript ${javaScriptEnabled ? 'on' : 'off'}`, async () => {
        const browser = await chromium.launch({ channel: 'chrome', headless: true });
        try {
            const context = await browser.newContext({ javaScriptEnabled });
            const page = await context.newPage();
            for (const width of [360, 540, 541, 768, 1280]) {
                await page.setViewportSize({ width, height: 900 });
                await page.goto(baseURL, { waitUntil: 'networkidle' });
                const menu = page.locator('[data-menu-toggle]');
                const navigation = page.getByRole('navigation', { name: 'Primary navigation' });
                const header = page.locator('.site-header');
                assert.ok(await header.getByAltText('EFORGE').evaluate(image => image.naturalWidth > 0));
                for (const name of ['Sign in', 'Cart (0)', 'Create account']) {
                    assert.ok(await header.getByRole('link', { name, exact: true }).isVisible(), name);
                }
                if (width > 900) {
                    const box = await navigation.boundingBox();
                    assert.ok(Math.abs(box.x + box.width / 2 - width / 2) < 1, 'Menu is centred');
                }
                if (javaScriptEnabled && width <= 900) {
                    assert.equal(await navigation.isVisible(), false, 'Enhanced menu starts closed');
                    await menu.click();
                    assert.equal(await menu.getAttribute('aria-expanded'), 'true');
                    const padding = await navigation.evaluate(element => getComputedStyle(element).paddingInlineStart);
                    assert.equal(padding, width <= 540 ? '20px' : '36px', `Menu spacing at ${width}px`);
                }
                assert.equal(await navigation.isVisible(), true, `Navigation reachable at ${width}px`);
                for (const name of ['Shop', 'Compare', 'About', 'Contact']) {
                    assert.equal(await navigation.getByRole('link', { name, exact: true }).isVisible(), true, `${name} reachable`);
                }
                if (javaScriptEnabled && width <= 900) {
                    await page.keyboard.press('Escape');
                    assert.equal(await navigation.isVisible(), false);
                    assert.equal(await menu.evaluate(element => element === document.activeElement), true, 'Escape returns focus');
                    await menu.click();
                } else if (!javaScriptEnabled) {
                    assert.equal(await menu.isVisible(), false, 'No inert menu button without JS');
                    await assertFallbackLayout(page, navigation);
                }
                await navigation.getByRole('link', { name: 'Shop', exact: true }).click();
                await page.waitForLoadState('networkidle');
                assert.equal(new URL(page.url()).pathname, '/shop', 'Shop link works');
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true, 'No horizontal overflow');
            }
            await context.close();
        } finally {
            await browser.close();
        }
    });
}

test('fallback layout guard detects navigation overlapping page content', async () => {
    const browser = await chromium.launch({ channel: 'chrome', headless: true });
    try {
        const context = await browser.newContext({ javaScriptEnabled: false, viewport: { width: 360, height: 900 } });
        const page = await context.newPage();
        await page.goto(baseURL, { waitUntil: 'networkidle' });
        const navigation = page.getByRole('navigation', { name: 'Primary navigation' });
        // Simulate the regression: out-of-flow navigation covers the main content.
        await navigation.evaluate(element => {
            element.style.position = 'absolute';
            element.style.top = '100%';
            element.style.left = '0';
        });
        await assert.rejects(() => assertFallbackLayout(page, navigation), {
            message: 'Fallback navigation stays above page content',
        });
        await context.close();
    } finally {
        await browser.close();
    }
});
