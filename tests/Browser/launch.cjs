const { chromium, firefox } = require('playwright');

module.exports = function launchBrowser() {
    switch (process.env.QA_BROWSER || 'chrome') {
        case 'chrome': return chromium.launch({ channel: 'chrome', headless: true });
        case 'firefox': return firefox.launch({ headless: true });
        default: throw new Error('QA_BROWSER must be chrome or firefox');
    }
};
