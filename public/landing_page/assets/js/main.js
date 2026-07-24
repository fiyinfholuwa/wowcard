document.addEventListener('DOMContentLoaded', function () {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 600,
            easing: 'ease-in-out',
            once: true,
            mirror: false,
        });
    }

    if (typeof GLightbox !== 'undefined') {
        GLightbox({ selector: '.glightbox' });
    }

    if (typeof Swiper !== 'undefined') {
        var testimonialsSlider = document.querySelector('.testimonials-slider');
        if (testimonialsSlider) {
            new Swiper(testimonialsSlider, {
                loop: true,
                speed: 600,
                autoplay: { delay: 5000, disableOnInteraction: false },
                slidesPerView: 'auto',
                pagination: {
                    el: '.swiper-pagination',
                    type: 'bullets',
                    clickable: true,
                },
                breakpoints: {
                    320: { slidesPerView: 1, spaceBetween: 20 },
                    768: { slidesPerView: 2, spaceBetween: 24 },
                    1200: { slidesPerView: 3, spaceBetween: 30 },
                },
            });
        }
    }
});
