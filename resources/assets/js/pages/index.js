import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
gsap.registerPlugin(ScrollTrigger);

$(function () {
    const $wrapper = $('.gsap-wrapper');
    const $cards = $wrapper.children();
    const $container = $wrapper.parent();

    const cardStep = $cards.eq(1).offset().left - $cards.eq(0).offset().left;

    const centerOffset = ($container.width() - $cards.eq(0).outerWidth()) / 2;

    gsap.fromTo('.gsap-wrapper',
        {
            x: centerOffset
        },
        {
            x: centerOffset - cardStep * ($cards.length - 1),
            ease: 'none',
            scrollTrigger: {
                trigger: '.explore-section',
                start: 'bottom bottom',
                end: `+=${cardStep * ($cards.length - 1)}`,
                scrub: 1,
                pin: true,
            }
        }
    );
});
