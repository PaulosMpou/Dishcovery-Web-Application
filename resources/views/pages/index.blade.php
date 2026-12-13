@extends('master', ['pageHeadingName' => 'Dishcovery'])
@section('page', 'index')
@section('content')
    <section class="container-fluid landing-hero d-flex align-items-center overflow-hidden">
        <img class="hero-img" src="./images/landing/landing-hero.png"
            alt="a bowl of spaghetti surrounded by the ingredients that were used" data-aos="zoom-out">
        <div class="overlay"></div>

        <div class="container hero-content z-2 position-relative">
            <div class="row">
                <div
                    class="col-lg-6 col-md-8 col-12 text-center text-md-start d-flex flex-column align-items-center align-items-md-start">
                    <span class="tagline bright">Welcome to Discovery...with a "dish"</span>
                    <h2 class="hero-title section-title bright">Turn what you have <br> into something delicious.</h2>
                    <p class="bright">Discover personalized recipes using ingredients you already have. Less waste, more
                        flavor, and endless possibilities.</p>
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start"> <a
                            href="/find" class="btn light-btn">Start Cooking</a> <a href="#explore-section"
                            class="left-to-right-hover right-to-left-hover light-hover-effect">Explore
                            how it works</a></div>
                </div>

            </div>
        </div>
    </section>

    <section class="explore-section container-fluid text-center" id="explore-section">
        <div class="container position-relative">
            @include('icons.olive-leaf-right')
            @include('icons.olive-leaf-left')
            <span class="tagline text-center w-100">HOW IT WORKS</span>
            <div class="title-field d-flex justify-content-center">
                <h2 class="section-title d-inline-block" data-aos="zoom-in-right">Your Ingredients.</h2>
                <h2 class="section-title d-inline-block" data-aos="zoom-in-left"> Our Suggestions.</h2>
            </div>
            <p class="explore-intro-text">What you have today could be what you crave tomorrow.</p>

            <div class="row overflow-hidden">
                <div class="gsap-wrapper d-flex flex-nowrap">
                    <div class="card-wrapper col-10 col-sm-8">
                        <div class="card text-start p-relative">
                            <span class="card-count"><b>01</b> | 03</span>
                            <h3 class="card-title section-title">Tell us what you have.</h3>
                            <p class="card-explanation">Add the ingredients you already have in your kitchen, from everyday
                                essentials to whatever's left in your fridge. We'll help you turn them into something
                                delicious.</p>
                            <div class="card-img-wrapper"><img src="./images/landing/dishcovery-ingredients.png"
                                    alt="spaghetti meal ingredients on top of a wooden cutting board"></div>

                        </div>
                    </div>
                    <div class="card-wrapper  col-10 col-sm-8">
                        <div class="card text-start p-relative">
                            <span class="card-count"><b>02</b> | 03</span>
                            <h3 class="card-title section-title">Let the ideas flow.</h3>
                            <p class="card-explanation">Discover delicious recipes inspired by the ingredients you've
                                chosen. From quick everyday meals to something a little more adventurous, find the perfect
                                dish to satisfy your cravings.</p>
                            <div class="card-img-wrapper"><img src="./images/landing/dishcovery-prepared-pasta.png"
                                    alt="spaghetti meal ingredients on top of a wooden cutting board"></div>

                        </div>
                    </div>
                    <div class="card-wrapper col-10 col-sm-8">
                        <div class="card text-start p-relative">
                            <span class="card-count"><b>03</b> | 03</span>
                            <h3 class="card-title section-title">Love it? Keep it.</h3>
                            <p class="card-explanation">Found a recipe you can't wait to make again? Save it to your
                                personal collection and keep all your favorites in one place, ready whenever inspiration
                                strikes.</p>
                            <div class="card-img-wrapper"><img src="./images/landing/dishcovery-saved-recipes.png"
                                    alt="spaghetti meal ingredients on top of a wooden cutting board"></div>

                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <a href="/find" class="btn ms-auto me-auto">Generate Recipe</a>
            </div>
        </div>





    </section>
@endsection
