<div class="article-wrapper col-lg-9 col-sm-10 col-12 position-relative" data-id="{{$recipe->id}}">
    <article class="article">
        <h3 class="recipe-article-title section-title section-secondary-title">
            <a href="/recipe/{{$recipe->id}}" class="stretched-link">{{$recipe->title}}</a>
        </h3>

        <p class="recipe-article-text">{{$recipe->recipe_text}}</p>

        <div class="extra-information d-flex dark-icons">
            <div class="d-inline-flex">@include('icons.duration')<span class="bright duration mb-0"></span><span
                    class="bright mb-0">{{$recipe->duration}} mins.</span></div>

            <div class="separator"></div>

            <div class="d-inline-flex">@include('icons.difficulty')<span class="bright difficulty mb-0">{{$recipe->difficulty}}</span>
            </div>
        </div>

        <button class="delete-wrapper"> @include('icons.delete')</button>
    </article>
</div>
