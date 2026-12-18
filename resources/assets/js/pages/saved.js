import { showToast } from '../partials/toast';

$(function () {
    $('.delete-recipe-btn').on('click', function (e) {
        e.preventDefault();
        !$('.delete-wrapper').hasClass('visible') ? $('.delete-wrapper').addClass('visible') : $('.delete-wrapper').removeClass('visible');
    })

    $('.delete-wrapper').on('click', function () {
        console.log('clicked');
        let article = $(this).closest('.article-wrapper');
        let id = article.attr('data-id');
        console.log('clicked')
        console.log(article);
        console.log(id);

        $.ajax({
            url: `/delete-recipe/${id}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                article.remove();
                showToast('Recipe successfully deleted!');
                if ($('.article-wrapper').length === 0) {
                    $('.no-recipes').removeClass('d-none');
                    $('.actions-wrapper').addClass('d-none');
                }


            },
            error: function (xhr) {
                showToast('Oops! Something went wrong!');
                console.log(xhr.status);
                console.log(xhr.responseText);
            }
        })
    })


})
