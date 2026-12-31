const locator = document.querySelector('[data-showroom-map]');
if (locator) {
    import('./showroom-map').then(({ showMap }) => showMap(locator)).catch(() => {
        // The showroom addresses and directions links remain usable without the map.
        locator.querySelector('.store-map').hidden = true;
        locator.querySelector('.map-options').hidden = true;
    });
}
