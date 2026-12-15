@extends('master', ['pageHeadingName' => 'Saved Recipes', 'staticHeader' => 'static', 'backgroundColor' => 'olive-background'])
@section('page-title', 'Saved Recipes')
@section('content')
    <section class="articles-section-wrapper container-fluid header-gap">
        <div class="title-wrap bright-wrap">
            <h2 class="section-title">Saved Recipes</h2>
        </div>
        <div class="articles-section container">
            <div class="row d-flex flex-column">
                @foreach($recipes as $recipe)
                    @include('partials.recipe-article')
                @endforeach
            </div>
        </div>
    </section>

@endsection
