import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

export function showMap(locator) {
    const canvas = locator.querySelector('.store-map');
    const options = locator.querySelector('.map-options');
    const buttons = [...options.querySelectorAll('button')];
    canvas.hidden = false;
    const map = L.map(canvas, {
        scrollWheelZoom: false,
        minZoom: 10, // Keep the permanent labels apart at the widest view.
        zoomAnimation: false,
        fadeAnimation: false,
    });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    const bounds = L.latLngBounds([]);
    for (const button of options.querySelectorAll('[data-branch]')) {
        const store = document.getElementById(button.dataset.branch);
        const pin = store.querySelector('template').content.firstElementChild.cloneNode(true);
        pin.href = store.querySelector('[data-directions]').href;
        const position = JSON.parse(button.dataset.position);
        bounds.extend(position);
        L.marker(position, {
            icon: L.divIcon({ html: pin, className: 'store-marker', iconSize: [0, 0] }),
            keyboard: false, // The directions link is the keyboard target.
            interactive: false,
        }).addTo(map);
    }

    function focusStore(button) {
        for (const item of buttons) item.setAttribute('aria-pressed', String(item === button));
        if (button.dataset.position) {
            map.setView(JSON.parse(button.dataset.position), 16, { animate: false });
        } else {
            // Leave space above the northern pin for its label and below for attribution.
            map.fitBounds(bounds, { paddingTopLeft: [0, 124], paddingBottomRight: [0, 32], animate: false });
        }
    }
    for (const button of buttons) button.addEventListener('click', () => focusStore(button));
    options.hidden = false;
    focusStore(buttons[0]);
    map.on('resize', () => focusStore(options.querySelector('[aria-pressed="true"]')));
}
