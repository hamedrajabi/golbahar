const slider = document.getElementById('scrollWrapper');
const btnLeft = document.getElementById('leftBtn');
const btnRight = document.getElementById('rightBtn');

let isDown = false;
let startX;
let scrollLeft;

/* Mouse */
slider.addEventListener('mousedown', (e) => {
    isDown = true;
    startX = e.pageX;
    scrollLeft = slider.scrollLeft;
});

document.addEventListener('mouseup', () => isDown = false);

slider.addEventListener('mousemove', (e) => {
    if (!isDown) return;
    e.preventDefault();
    slider.scrollLeft = scrollLeft - (e.pageX - startX) * 1.5;
});

/* Touch */
slider.addEventListener('touchstart', (e) => {
    startX = e.touches[0].pageX;
    scrollLeft = slider.scrollLeft;
}, { passive: true });

slider.addEventListener('touchmove', (e) => {
    slider.scrollLeft = scrollLeft - (e.touches[0].pageX - startX) * 1.5;
}, { passive: true });

/* Buttons */
const scrollAmount = 300;

btnLeft.addEventListener('click', () => {
    slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
});

btnRight.addEventListener('click', () => {
    slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
});