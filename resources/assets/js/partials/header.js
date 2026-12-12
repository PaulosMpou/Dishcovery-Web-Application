$(function () {
    if (!$('.header-wrapper').hasClass('static')) {
        $(window).on('scroll', () => {
            (window.scrollY > 30) ? (
                $('.header-wrapper').addClass('adjusted'),
                $('.navigation-list li a:first-child').removeClass('light-hover-effect'),
                $('.navigation-list .btn').removeClass('light-btn'),
                $('.mob-btn-wrapper').addClass('adjusted')
            ) : (
                $('.header-wrapper').removeClass('adjusted'),
                $('.navigation-list li a:first-child').addClass('light-hover-effect'),
                $('.navigation-list .btn').addClass('light-btn'),
                $('.mob-btn-wrapper').removeClass('adjusted')

            )
        })

    }


    $('.mob-btn-wrapper').on('click', () => {
        $('.mob-btn-wrapper').addClass('clicked')
        $('.mobile-menu').addClass('opened')
        $('body').css('overflow', 'hidden')
    })

    $('.x-menu-icon').on('click', () => {
        $('.mob-btn-wrapper').removeClass('clicked')
        $('.mobile-menu').removeClass('opened')
        $('body').css('overflow-y', 'visible')
    })
})
