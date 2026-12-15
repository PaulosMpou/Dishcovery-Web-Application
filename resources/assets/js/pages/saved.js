// $(function () {
//     $.ajax({
//         url: '/saved',
//         method: 'GET',
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         success: function (response) {
//             $.each(response.recipes, function (index, recipe) {
//                 let article = $($('#recipe-template').html());
//                 article.find('.recipe-article-title a').text(recipe.title);
//                 article.find('.recipe-article-text').text(recipe.recipe_text);
//                 article.find('.difficulty').text(recipe.difficulty);
//                 article.find('.duration').text(recipe.duration);

//                 $('.articles-section .row').append(article);
//             })
//         },
//         error: function (xhr) {
//             showToast('Oops! Something went wrong. Try again!');
//             console.log(xhr.status);
//             console.log(xhr.responseText);
//         }
//     })
// })
