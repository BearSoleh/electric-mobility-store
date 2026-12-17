const enquiry = document.querySelector('[data-enquiry]');
if (enquiry) {
    enquiry.querySelector('form').addEventListener('submit', event => {
        event.preventDefault();
        const data = new FormData(event.currentTarget);
        const name = [data.get('first'), data.get('last')].join(' ').trim();
        const subject = data.get('subject').trim() || 'Showroom enquiry';
        const body = [data.get('message'), '', name, data.get('email')].join('\r\n');
        window.location.href = 'mailto:' + data.get('showroom')
            + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
    });
    enquiry.hidden = false;
}

const locator = document.querySelector('[data-showroom-map]');
if (locator) {
    import('./showroom-map').then(({ showMap }) => showMap(locator)).catch(() => {
        // The showroom addresses and directions links remain usable without the map.
        locator.querySelector('.store-map').hidden = true;
        locator.querySelector('.map-options').hidden = true;
    });
}
