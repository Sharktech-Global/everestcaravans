document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.warrior-slider').forEach(function (slider) {
        if (slider.swiper || typeof Swiper === 'undefined') return;
        new Swiper(slider, {
            slidesPerView: 1,
            spaceBetween: 32,
            speed: 650,
            autoHeight: true,
            keyboard: { enabled: true },
            navigation: {
                nextEl: slider.querySelector('.warrior-next'),
                prevEl: slider.querySelector('.warrior-prev')
            },
            pagination: {
                el: slider.querySelector('.swiper-pagination'),
                clickable: true
            },
            a11y: { enabled: true }
        });
    });
    if (window.lucide) window.lucide.createIcons();
});
