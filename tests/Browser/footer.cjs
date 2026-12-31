const { test } = require('node:test');
const assert = require('node:assert/strict');
const launchBrowser = require('./launch.cjs');

test('footer posts to the internal inbox, both icons decode', async () => {
    const base = new URL(process.env.QA_BASE_URL || 'http://127.0.0.1:8001');
    assert.equal(base.hostname, '127.0.0.1');
    const browser = await launchBrowser();
    try {
        const page = await browser.newPage({reducedMotion:'reduce'});
        await page.goto(base.href);
        const icons = await page.locator('link[rel=icon]').evaluateAll(links =>
            Promise.all(links.map(async link => {
                const img = new Image();
                img.src = link.href;
                await img.decode();
                return new URL(link.href).pathname;
            })));
        assert.deepEqual(icons, ['/favicon.ico', '/favicon.svg']);
        const form = page.locator('[data-enquiry] form');
        await form.waitFor({ timeout: 5000 });
        assert.equal(await form.evaluate(el => el.checkValidity()), false);
        for (const [key, value] of Object.entries({
            first: 'Test', last: 'User', email: 'qa@example.test', message: 'Harga & stok?', subject: 'A + B'
        })) await form.locator('[name=' + key + ']').fill(value);
        await page.route('**/enquiries', route => route.fulfill({ status: 204 }));
        for (const code of ['pj','kk']) {
            await form.locator('select').selectOption(code);
            const sent = page.waitForRequest(req => req.method() === 'POST', {timeout:5000});
            await form.locator('button').click();
            const req = await sent;
            assert.equal(req.url(), new URL('/enquiries',base).href);
            assert.equal(new URLSearchParams(req.postData()).get('showroom'),code);
        }
        const video = page.locator('video.hero-media');
        await page.locator('[data-video-toggle]').click();
        await page.waitForFunction(() => document.querySelector('video').currentTime > 0, null, {timeout:10000});
        await page.locator('[data-video-toggle]').click();
        assert.ok(await video.evaluate(el => el.paused && el.muted));
    } finally {
        await browser.close();
    }
});
