@extends('master', ['pageHeadingName' => 'Find a Recipe'])
@section('page-title', 'Find a Recipe')
@section('page','find')
@section('content')
    <section class="find-hero container-fluid d-flex align-items-center overflow-hidden">
        <img class="hero-img" src="./images/find/find-hero-img.png" alt="a kitchen table with ingredients, a cutting board and olive oil." data-aos='zoom-out'>
        <div class="overlay"></div>
        <div class="container hero-content z-2">
            <div class="row">
                <div class="col-12 d-flex justify-content-center align-items-center flex-column ms-auto me-auto">
                    <h2 class="section-title bright text-center">What's in Your Kitchen?</h2>
                    <p class="bright text-center">Add your ingredients and discover delicious recipes tailored to what you have.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="generation-section container gap">
        <div class="title-wrap"><h2 class="section-title">Build your Ingredients List</h2></div>

        <div class="row d-flex">
            <div class="col-6 form-wrapper flex-no-wrap">
                <form action="" class="ingredient-form d-flex flex-column">
                    <label for="ingredient" class="ingredient-label  bright" >Enter a desired ingredient</label>
                    <input type="text" name="ingredient" class="ingredient bright" id="ingredient" placeholder="e.g. spaghetti">
                    <button type="submit" class="btn add-btn d-block ms-auto mt-auto">Add to the list</button>
                </form>
            </div>
            <div class="col-6 added-ingredients">
                <h3 class="dark-text section-secondary-title">Your ingredients:</h3>
                <p class="no-ingredients">No Ingredients added yet</p>
                <ul class="ingredients-list d-flex flex-wrap gap-2"></ul>
            </div>
        </div>
    </section>

@endsection
