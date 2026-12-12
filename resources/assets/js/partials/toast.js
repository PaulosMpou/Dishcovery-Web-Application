$(function () {
    $('.toast-x-icon').on('click', function () {
        $('.toast-window-wrapper').stop(true).fadeOut();
        $('.progress-bar').stop(true);
    })
})


export function showToast(prompt) {
    $('.toast-prompt').text(prompt);
    $('.toast-window-wrapper').fadeIn(400).delay(2000).fadeOut(400);
    $('.progress-bar').css('width', '100%').delay(400).animate({ width: '0%' }, 2000, 'linear');
}
