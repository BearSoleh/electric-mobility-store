// Run against the isolated QA server. Supply Playwright through NODE_PATH.
const { test } = require('node:test');
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const baseURL = process.env.QA_BASE_URL || 'http://127.0.0.1:8001';
assert.equal(new URL(baseURL).hostname, '127.0.0.1', 'Use a local QA server');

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
                if (javaScriptEnabled && width <= 900) {
                    assert.equal(await navigation.isVisible(), false, 'Enhanced menu starts closed');
                    await menu.click();
                    assert.equal(await menu.getAttribute('aria-expanded'), 'true');
                    const padding = await navigation.evaluate(element => getComputedStyle(element).paddingInlineStart);
                    assert.equal(padding, width <= 540 ? '20px' : '36px', `Menu spacing at ${width}px`);
                }
                assert.equal(await navigation.isVisible(), true, `Navigation reachable at ${width}px`);
                for (const name of ['Shop', 'About', 'Cart (0)', 'Sign in', 'Create account']) {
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
