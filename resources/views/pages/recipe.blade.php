@extends('master', ['pageHeadingName' => '{{ $recipe->title }}', 'staticHeader' => 'static', 'backgroundColor' => 'olive-background'])
@section('page-title', $recipe->title)
@section('page', 'article')
@section('content')
    <section class="container-fluid recipe-section header-gap">
        <div class="container recipe-wrapper position-relative">
            <div class="icon-wrapper" data-aos='zoom-in' data-aos-delay="500"> @include('icons.olive-leaf-left')</div>
            <div class="icon-wrapper"data-aos='zoom-in' data-aos-delay="900">@include('icons.olive-leaf-right')</div>

            <article class="recipe">
                <div class="row d-flex flex-column">
                    <div class="recipe-title-wrapper col-xl-8 col-lg-10 col-sm-9 col-10 d-flex justify-content-center justify-content-sm-end">
                        <h2 class="section-title bright text-center text-sm-start">{{ $recipe->title }}</h2>
                    </div>

                    <div class="recipe-text-wrapper col-lg-7 col-md-8 col-sm-10 col-12 ms-auto">
                        <p class="bright">{{ $recipe->recipe_text }}</p>
                    </div>

                    <div class="extra-wrap col-xl-8 col-lg-10 col-md-9 col-sm-11 col-10">
                        <div class="extra-information d-flex w-auto align-self-start">
                            <div class="d-inline-flex">@include('icons.duration')<span
                                    class="bright duration mb-0"></span><span class="bright mb-0">{{ $recipe->duration }}
                                    mins.</span></div>

                            <div class="separator"></div>

                            <div class="d-inline-flex">@include('icons.difficulty')<span
                                    class="bright difficulty mb-0">{{ $recipe->difficulty }}</span>
                            </div>
                        </div>
                    </div>

                </div>


            </article>

        </div>
    </section>

@endsection
