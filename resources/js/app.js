import './phase-two';
import './phase-three';
import './phase-four';
import './comparison';
import './showrooms';

const video = document.querySelector('video.hero-media');
if (video) {
    const toggle = document.querySelector('[data-video-toggle]');
    video.controls = false;
    toggle.hidden = false;
    video.addEventListener('play', () => toggle.textContent = 'Pause video');
    video.addEventListener('pause', () => toggle.textContent = 'Play video');
    video.addEventListener('error', () => toggle.hidden = true);
    const play = () => video.play().catch(() => toggle.textContent = 'Play video');
    toggle.addEventListener('click', () => video.paused ? play() : video.pause());
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) play();
}
