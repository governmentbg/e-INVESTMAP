const bannerContainer = document.querySelectorAll('.banner-carousel__container');

const bannerCarousel = elm => {
    const bannersContainer = elm;
    const track = elm.querySelector('.banner-carousel__track');
    const items = [...elm.querySelectorAll('.banner-carousel__item')];
    const prevBtn = elm.querySelector('.banner-carousel__prev');
    const nextBtn = elm.querySelector('.banner-carousel__next');

    let itemWidth = items[0].offsetWidth; // Width of a single item
    let currentPosition = 0; // Current scroll position

    function updateButtons() {
        carouselPrevBtn.disabled = currentPosition === 0;
        carouselNextBtn.disabled = currentPosition >= items.length - visibleCount;
    }

    function calculateVisibleCount() {
        itemWidth = items[0].offsetWidth;
        return Math.floor(elm.querySelector('.banner-carousel').offsetWidth / itemWidth);
    }

    let visibleCount = calculateVisibleCount();

    window.addEventListener('resize', () => {
        visibleCount = calculateVisibleCount();
        updateButtons();
    });

    prevBtn.addEventListener('click', () => {
        currentPosition = Math.max(currentPosition - visibleCount, 0);
        track.style.transform = `translateX(-${currentPosition * itemWidth}px)`;
        updateButtons();
    });

    nextBtn.addEventListener('click', () => {
        currentPosition = Math.min(currentPosition + visibleCount, items.length - visibleCount);
        track.style.transform = `translateX(-${currentPosition * itemWidth}px)`;
        updateButtons();
    });

    updateButtons();
};

if (bannerContainer.length > 0) {
    bannerContainer.forEach(carousel => bannerCarousel(carousel));
}
