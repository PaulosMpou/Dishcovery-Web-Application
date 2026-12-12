import {showToast} from '../partials/toast';

$(function () {

    // Events occuring when pressing "Add to the list"
    $('.ingredient-form').on('submit', function (e) {
        e.preventDefault();
        if ($('.ingredient').val().trim() != '') {
            if (!$('.no-ingredients').hasClass('d-none')) $('.no-ingredients').addClass('d-none');
            let ingredientAdded = $('.ingredient').val();
            let ingredientListItem = $('<li>').text(ingredientAdded).append($('<button>').attr('type', 'button').attr('aria-label', `Remove ${ingredientAdded}`));
            $('.ingredients-list').append(ingredientListItem);
            if ($('.ingredients-list > li ').length > 3)
                $('.generate-recipe-btn').removeClass('d-none');
        }

        this.reset();


    })


    // Events occuring when pressing the "x" mark on an ingredient label.

    $('.ingredients-list').on('click', 'button', function () {
        $(this).parent().remove();

        if ($('.ingredients-list > li ').length === 0) $('.no-ingredients').removeClass('d-none')
        else if ($('.ingredients-list > li ').length < 4) $('.generate-recipe-btn').addClass('d-none')
    })


    // Events occuring when pressing "Generate"

    $('.generate-recipe-btn').on('click', function () {
        showToast('Your recipe is being generated...');
        let ingredients = [];

        $('.ingredients-list > li').each(function () {
            ingredients.push($(this).text().trim());
        })

        $.ajax({
            url: '/generate-recipe',
            method: 'POST',
            data: {
                ingredients: ingredients
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {

                $('.recipe-title').text(response.title);
                $('.recipe-text').text(response.recipe);
                $('.difficulty').text(response.difficulty);
                $('.duration').text(response.duration);


                $('.generated-recipe-wrapper').slideDown(400, function () {
                    this.scrollIntoView({ behavior: 'smooth' });
                })
            },
            error: function (xhr) {
                showToast('Oops! Something went wrong. Try again!');
                console.log(xhr.status);
                console.log(xhr.responseText);
            }
        })
    })


    // Events occuring when pressing "Save Recipe"
    $('.save-btn').on('click', function (e) {
        e.preventDefault();

        $.ajax({
            url: '/save-recipe',
            method: 'POST',
            data: {
                title: $('.recipe-title').text(),
                recipe_text: $('.recipe-text').text(),
                duration: $('.duration').text(),
                difficulty: $('.difficulty').text()
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                showToast('The recipe has been saved!');
            },
            error: function (xhr) {
                console.log(xhr.status);
                console.log(xhr.responseText);
            }
        })
    })

})

//Events occuring when pressing the "Generate Another" right after the recipe has been viewed.

$('.generate-another').on('click', function (e) {
    e.preventDefault();
    $('.generated-recipe-wrapper').slideUp(400);
    $('.ingredients-list').empty();
    $('.no-ingredients').removeClass('d-none');
    $('.generate-recipe-btn').addClass('d-none');
})

