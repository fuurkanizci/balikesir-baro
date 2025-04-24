import Swal from 'sweetalert2';  // SweetAlert2'yi önce import edin
import 'swiper/swiper-bundle.min.css';
import Swiper, { Navigation, Pagination } from 'swiper';
import 'magnific-popup';

Swiper.use([Navigation, Pagination]);

window.Swal = Swal;
window.Swal.mixin({
    focusCancel: false,
    focusConfirm: false,
    focusDeny: false
});

import './bootstrap.js';
import '../scss/app.scss';
import.meta.glob([
    '../images/**'
]);

document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    } else {
        console.error('Navbar bulunamadı! .navbar sınıfını kontrol edin.');
    }

    const mybutton = document.getElementById("scrollToTopBtn");
    if (mybutton) {
        window.onscroll = function () {
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        };

        mybutton.onclick = function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        };
    } else {
        console.error('"scrollToTopBtn" ID\'li bir element bulunamadı!');
    }

    var swiper = new Swiper(".mySwiper", {
        spaceBetween: 0,
        centeredSlides: true,
        allowTouchMove: false,
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });


});

document.addEventListener('DOMContentLoaded', function () {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('#navbarContent');
    document.addEventListener('click', function (e) {
        if (!navbarCollapse.contains(e.target) && !navbarToggler.contains(e.target)) {
            navbarCollapse.classList.remove('show');
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter");

    const animateCounter = (counter) => {
        const updateCount = () => {
            const target = +counter.getAttribute("data-count");
            const count = +counter.innerText;
            const increment = target / 200;
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };

        updateCount();
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    animateCounter(counter);
                    observer.unobserve(counter);
                }
            });
        },
        { threshold: 0.5 }
    );

    counters.forEach((counter) => {
        observer.observe(counter);
    });
});


const swiper = new Swiper('.mySwiper1', {
    slidesPerView: 3,
    spaceBetween: 0,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    breakpoints: {
        320: {
            slidesPerView: 1,
            spaceBetween: 10,
        },
        640: {
            slidesPerView: 2,
            spaceBetween: 15,
        },
        1024: {
            slidesPerView: 3,
            spaceBetween: 20,
        },
    },
});






$(document).ready(function () {
    $('.popup-gallery').magnificPopup({
        delegate: 'a',
        type: 'image',
        gallery: {
            enabled: false,
            navigateByImgClick: true,
            preload: [0, 1]
        },
        image: {
            tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',

        }
    });

    $('.icon-overlay .image-link').click(function (e) {
        e.preventDefault();

        var imageUrl = $(this).closest('.popup-gallery').find('a').attr('href');

        $.magnificPopup.open({
            items: {
                src: imageUrl
            },
            type: 'image'
        });
    });
});

if (document.getElementById('page-loader')) {
    window.showLoader = function () {
        const loader = document.getElementById('page-loader');
        loader.classList.remove('hide');
        document.body.style.overflow = 'hidden';
    };

    window.hideLoader = function () {
        const loader = document.getElementById('page-loader');
        loader.classList.add('hide');
        document.body.style.overflow = '';
    };

    showLoader();

    window.addEventListener('load', () => {
        setTimeout(() => {
            hideLoader();
        }, 500);
    });
}



