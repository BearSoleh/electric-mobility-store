const { test } = require('node:test');
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

test('showroom pins fit the overview and link to their own directions', async () => {
    const base = new URL(process.env.QA_BASE_URL || 'http://127.0.0.1:8001');
    assert.equal(base.hostname, '127.0.0.1');
    const browser = await chromium.launch({ channel: 'chrome', headless: true });
    try {
        const page = await browser.newPage({ reducedMotion: 'reduce' });
        // Layout tests should not depend on third-party tile availability.
        await page.route('https://tile.openstreetmap.org/**', route => route.abort());
        await page.goto(new URL('/contact', base).href);
        const map = page.locator('.store-map');
        const pins = map.locator('.store-pin');
        await pins.first().waitFor({ timeout: 5000 });
        await page.evaluate(() => document.fonts.ready);
        assert.equal(await pins.count(), 2);
        assert.equal(await map.locator('iframe, polyline, .leaflet-overlay-pane path').count(), 0);
        for (const width of [1440, 768, 390, 320]) {
            await page.setViewportSize({ width, height: 850 });
            await page.locator('.map-options button').first().click();
            const box = await map.boundingBox();
            const [pj, kk] = await Promise.all([pins.first().boundingBox(), pins.last().boundingBox()]);
            for (const pin of [pj, kk]) {
                assert.ok(pin.x >= box.x && pin.x + pin.width <= box.x + box.width);
                assert.ok(pin.y >= box.y && pin.y + pin.height <= box.y + box.height);
            }
            assert.ok(pj.y + pj.height < kk.y, 'Labels stay separate');
        }
        for (const name of ['Petaling Jaya', 'Kota Kemuning']) {
            const pin = pins.filter({ hasText: 'EFORGE ' + name });
            const link = new URL(await pin.getAttribute('href'));
            assert.equal(link.hostname, 'www.google.com');
            assert.equal(link.searchParams.get('destination'), 'EFORGE ' + name);
            await page.locator('.map-options').getByRole('button', { name }).click();
            await pin.click({ trial: true });
        }
        await page.getByRole('button', { name: 'Both stores' }).click();
        await pins.first().click({ trial: true });
        await pins.last().click({ trial: true });
    } finally {
        await browser.close();
    }
});
