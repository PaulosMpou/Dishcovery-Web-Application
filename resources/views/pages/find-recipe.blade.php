@extends('master', ['pageHeadingName' => 'Find a Recipe'])
@section('page-title', 'Find a Recipe')
@section('page', 'find')
@section('content')
    <section class="find-hero container-fluid d-flex align-items-center overflow-hidden">
        <img class="hero-img" src="./images/find/find-hero-img.png"
            alt="a kitchen table with ingredients, a cutting board and olive oil." data-aos='zoom-out'>
        <div class="overlay"></div>
        <div class="container hero-content z-2">
            <div class="row">
                <div class="col-12 d-flex justify-content-center align-items-center flex-column ms-auto me-auto">
                    <h2 class="section-title bright text-center">What's in Your Kitchen?</h2>
                    <p class="bright text-center">Add your ingredients and discover delicious recipes tailored to what you
                        have.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="generation-section container gap">
        <div class="title-wrap">
            <h2 class="section-title">Build your Ingredients List</h2>
        </div>

        <div
            class="row mx-0 d-flex flex-column flex-md-row align-items-center align-items-md-stretch justify-content-start justify-content-md-between gap-5 gap-md-0">
            <div class="col-11 col-sm-9 col-md-6 form-wrapper flex-no-wrap">
                <form action="" class="ingredient-form d-flex flex-column">
                    <label for="ingredient" class="ingredient-label  bright">Enter a desired ingredient</label>
                    <input type="text" name="ingredient" class="ingredient bright" id="ingredient"
                        placeholder="e.g. spaghetti">
                    <div class="btn-wrap d-flex ms-auto mt-auto flex-wrap">
                        <button type="submit" class="btn add-btn" type="submit">Add to the list</button>
                        <button class="btn add-btn d-none generate-recipe-btn" type="button">Generate</button>
                    </div>
                </form>
            </div>
            <div class="col-11 col-sm-9 col-md-6 added-ingredients">
                <h3 class="dark-text section-secondary-title">Your ingredients:</h3>
                <p class="no-ingredients">No Ingredients added yet</p>
                <div class="ingredients-wrapper">
                    <ul class="ingredients-list d-flex flex-wrap gap-2"></ul>
                </div>

            </div>
        </div>

    </section>

    <section class="generated-recipe-wrapper container-fluid gap">
        <section class="generated-recipe container">
            <div class="title-wrap bright-wrap">
                <h2 class="section-title">Your Generated Recipe</h2>
            </div>
            <div class="recipe-wrapper d-flex flex-column">
                <article class="recipe">
                    <h3 class="recipe-title"></h3>
                    <p class="recipe-text bright"></p>
                    <div class="extra-information third-color-icons">
                        <div class="d-inline-flex">@include('icons.duration')<span
                                class="bright duration mb-0"></span><span class="bright mb-0">mins.</span></div>

                                <div class="separator"></div>

                        <div class="d-inline-flex">@include('icons.difficulty')<span class="bright difficulty mb-0"></span>
                        </div>
                    </div>

                </article>
                <div class="recipe-actions d-flex align-items-center ms-auto">
                    <a href="" class="left-to-right-hover right-to-left-hover light-hover-effect save-btn">Save
                        Recipe</a>
                    <a href="" class="btn light-btn generate-another">Generate Another</a>
                </div>

            </div>
        </section>

    </section>

    @include('partials/toast')


@endsection
