const swiper = new Swiper('.hero-swiper-container', {
    // تنظیمات RTL برای فارسی
    // direction: 'horizontal',
    // rtl: true,
    // loop: true,

    // افکت اسلاید
    effect: 'fade', // استفاده از افکت فید برای تغییر نرم‌تر
    fadeEffect: { crossFade: true },

    // تنظیمات سرعت و تایمر
    speed: 800,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
    },

    // Pagination
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },

    // Navigation arrows
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
});

$(document).ready(function () {
    $('#custom-button-slider-left').click(function () {
        swiper.slideNext();
    });
    $('#custom-button-slider-right').click(function () {
        swiper.slidePrev();
    });
});


document.addEventListener("DOMContentLoaded", () => {
    if (!window.sectionIds) return;

    window.sectionIds.forEach((id) => {
        new Swiper(`.section-swiper-${id}`, {
            slidesPerView: 2,
            spaceBetween: 10,
            navigation: {
                nextEl: `.swiper-next-${id}`,
                prevEl: `.swiper-prev-${id}`,
            },
            breakpoints: {
                640: { slidesPerView: 3 },
                1024: { slidesPerView: 6 },
            },
        });
    });
});
