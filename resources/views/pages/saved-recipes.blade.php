@extends('master', ['pageHeadingName' => 'Saved Recipes', 'staticHeader' => 'static', 'backgroundColor' => 'olive-background'])
@section('page-title', 'Saved Recipes')
@section('page', 'saved')
@section('content')
    <section class="articles-section-wrapper container-fluid header-gap">
        <div class="title-wrap bright-wrap">
            <h2 class="section-title">Saved Recipes</h2>
        </div>
        <div
            class="actions-wrapper d-flex justify-content-sm-start justify-content-center container gap-3 {{ $recipes->isEmpty() ? 'd-none' : '' }}">
            <a href="" class="delete-recipe-btn third-color-btn btn"> @include('icons.delete') Delete</a>
            <a href="/find" class="btn light-btn">Generate Recipe</a>
        </div>
        <div class="articles-section container">
            <div class="row d-flex flex-column">
                @foreach ($recipes as $recipe)
                    @include('partials.recipe-article')
                @endforeach
            </div>
        </div>
    </section>

    <div
        class="no-recipes col-md-6 col-sm-7 col-9 d-flex flex-column gap-1 position-relative text-center {{ $recipes->isNotEmpty() ? 'd-none' : '' }}">
        <p>Your recipe collection is empty.</p>
        <p>Generate a recipe and save it to get started!</p>
        <a href="/find" class="btn light-btn">Generate Recipe</a>
    </div>

    @include('partials/toast')

@endsection
