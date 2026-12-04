const carousel = document.querySelector('#heroCarousel');
if (carousel) {
    const items = Array.from(carousel.querySelectorAll('.carousel-item'));
    const indicators = Array.from(carousel.querySelectorAll('[data-bs-slide-to]'));
    let currentIndex = Math.max(0, items.findIndex((item) => item.classList.contains('active')));

    const showSlide = (index) => {
        if (!items.length) return;
        currentIndex = (index + items.length) % items.length;
        items.forEach((item, itemIndex) => item.classList.toggle('active', itemIndex === currentIndex));
        indicators.forEach((indicator, indicatorIndex) => {
            indicator.classList.toggle('active', indicatorIndex === currentIndex);
            indicator.toggleAttribute('aria-current', indicatorIndex === currentIndex);
        });
    };

    carousel.querySelector('[data-bs-slide="prev"]')?.addEventListener('click', () => showSlide(currentIndex - 1));
    carousel.querySelector('[data-bs-slide="next"]')?.addEventListener('click', () => showSlide(currentIndex + 1));
    indicators.forEach((indicator) => indicator.addEventListener('click', () => showSlide(Number(indicator.dataset.bsSlideTo || 0))));
    window.setInterval(() => showSlide(currentIndex + 1), 4000);
}

const navbarCollapse = document.querySelector('.navbar-collapse');
const navbarToggle = document.querySelector('.navbar-toggler');
navbarToggle?.addEventListener('click', () => navbarCollapse?.classList.toggle('show'));
