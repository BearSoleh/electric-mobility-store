document.addEventListener('error', (event) => {
    const image = event.target;
    if (image instanceof HTMLImageElement && image.dataset.imageFallback) {
        const fallback = image.dataset.imageFallback;
        delete image.dataset.imageFallback;
        image.src = fallback;
        image.alt = 'Image unavailable';
    }
}, true);
