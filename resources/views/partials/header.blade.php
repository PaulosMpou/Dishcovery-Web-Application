<div class=" header-wrapper container-fluid {{isset($staticHeader) ? $staticHeader : ''}}">
    <header class="header container">
        <div class="row h-100">
            <div class="left-side d-flex align-items-center  h-100 col-lg-6 col-4">
                <a href="/" class="img-wrapper header-logo-wrapper">@include('icons.header-icon')</a>
                <a href="/">
                    <h2 class="header-title d-inline-block">Dishcovery</h2>
                </a>
            </div>

            <nav class="header-navigation col-lg-6 col-8 d-flex justify-content-end align-items-center">

                <div class="mob-btn-wrapper d-flex align-items-center d-sm-none">
                    <div class="mob-btn w-100"></div>
                </div>
                <ul class="navigation-list d-sm-flex d-none align-items-center">
                    <li><a href="/saved" class="left-to-right-hover right-to-left-hover light-hover-effect">Saved
                            Recipes</a></li>
                    <li><a href="/find" class="btn header-btn light-btn">Generate Recipe</a></li>
                </ul>
            </nav>



        </div>

    </header>
</div>

<div class="container-fluid mobile-menu d-block d-sm-none position-fixed">
    <div class="x-menu-icon position-absolute"></div>
    <div class="container h-100 position-relative">
            <a href="/" class="d-inline-flex mob-menu-title align-items-center">Dishcovery</a>

        <div class="row d-flex justify-content-end">
            <nav class="w-auto">
                <ul class="d-flex flex-column">
                    <li><a href="/saved" class="bright">Saved
                            Recipes</a></li>
                    <li><a href="/find" class="bright">Generate Recipe</a></li>
                </ul>
            </nav>
        </div>
        @include('icons.mobile-menu')
    </div>
</div>
