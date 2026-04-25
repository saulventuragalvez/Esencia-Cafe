document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.card-wrapper', {
    loop: true,
    spaceBetween: 30,

    // If we need pagination
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        dynamicBullets: true
    },

    // Navigation arrows
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },

    //   Responsive Breackpoints
    breakpoints: {
        0: {
            slidesPerView: 1
        },
        768: {
            slidesPerView: 2
        },
        1024: {
            slidesPerView: 3
        },
    },

    autoplay: {
    delay: 3000,
    },
    lazy: true,
    });
});

window.onscroll = function() {
    const scroll = window.scrollY;

    const barraNav = document.querySelector('.barra-navegacion');
    if(scroll > 250) {
        barraNav.classList.add('fixed-top');
    } else {
        barraNav.classList.remove('fixed-top');
    }
}

// Menu Hamburguesa
const btn = document.querySelector('.hamburger');
const nav = document.querySelector('.menu-principal');

btn.addEventListener('click', () => {
    nav.classList.toggle('active');
    btn.classList.toggle('active');
});

document.querySelectorAll('.menu-principal a').forEach(n => n.addEventListener('click', () => {
    btn.classList.remove('active');
    nav.classList.remove('active');
}));