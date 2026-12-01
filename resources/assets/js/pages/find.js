$(function () {
    $('.ingredient-form').on('submit', function (e) {
        e.preventDefault();
        if(!$('.no-ingredients').hasClass('d-none')) $('.no-ingredients').addClass('d-none');
        let ingredientAdded = $('.ingredient').val();
        let ingredientListItem = $('<li>').text(ingredientAdded).append($('<button>').attr('type', 'button').attr('aria-label', `Remove ${ingredientAdded}`));
        $('.ingredients-list').append(ingredientListItem);
        this.reset();

    })



    $('.ingredients-list').on('click', 'button', function(){
        $(this).parent().remove();

        if($('.ingredients-list > li ').length === 0)  $('.no-ingredients').removeClass('d-none');
    })
})
