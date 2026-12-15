import $ from 'jquery';
window.$ = window.jQuery = $;


import 'bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';


$(function () {
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-cubic',
    });

    // let resizeTimer;

    // $(window).on('resize', function () {
    //     clearTimeout(resizeTimer);

    //     resizeTimer = setTimeout(function () {
    //         location.reload();
    //     }, 300);
    // });
})




import('./partials/header');
import('./partials/toast');
const page = $('body').attr('data-page');

if (page === 'index') {
    import('./pages/index.js');
}

if (page === 'find') {
    import('./pages/find.js');
}

if(page === 'saved'){
    import('./pages/saved.js');
}
