import Swiper from 'swiper';
import { Autoplay, Navigation, Pagination, EffectFade } from 'swiper/modules';
import AOS from 'aos';

AOS.init({
    once: true,
    duration: 1100,
    // disable: 'mobile',
});

//--------------------
//---swiper depoimentos-------------
const swiperTestimonies = new Swiper('.swiper-testimonies', {
    modules: [Navigation, Pagination],
    spaceBetween: 30,
    autoHeight:true,

    pagination: {
        el: '.swiper-testimonies-pagination',
    },

    breakpoints: {
        992: {
            slidesPerView: 2,
        },
    },

    navigation: {
        nextEl: '.swiper-testimonies-button-next',
        prevEl: '.swiper-testimonies-button-prev',
    },

});

//--------------------
//---observer-------------
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.intersectionRatio >= 0.5) {
            entry.target.classList.add('on-view');
        } else {
            entry.target.classList.remove('on-view');
        }
    });
}, {
    root: null,
    threshold: [0, 0.25, 0.5, 0.75, 1.0],
    rootMargin: '100px 0px 0px 0px',
});
document.querySelectorAll('.observer-anchor').forEach((section) => {
    observer.observe(section);
});

//--------------------
//---swiper areas de atuação-------------
const swiperRoles = new Swiper('.swiper-roles', {
    modules: [EffectFade],
    effect: 'fade',
    fadeEffect: {
        crossFade: true
    },
    loop:true,
    spaceBetween: 100,
    autoHeight:true,
    // autoplay:{
    //     delay: 3190,
    // }
});

//--------------------
//---phone mask-------------
// var dynamicMask = function (val) {
//     return val.replace(/\D/g, '').length === 11 ? '(00) 0 0000-0000' : '(00) 0000-00009';
// },
// spOptions = {
//     onKeyPress: function(val, e, field, options) {
//         field.mask(dynamicMask.apply({}, arguments), options);
//     }
// };

$('.phone-mask').mask('(00) 0 0000-0000');
$('.token-mask').mask('000-000');
$('.card-mask').mask('0000 0000 0000 0000');
$('.expire-mask').mask('00');
$('.cvv-mask').mask('000');
$('.cep-mask').mask('00000-000');
$('.cpf-mask').mask('000.000.000-00');
$('.cnpj-mask').mask('00.000.000/0000-00');
