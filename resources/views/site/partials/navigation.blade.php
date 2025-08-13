<!-- Main Header -->
<header class="main-header {{ request()->routeIs('site.index') || request()->routeIs('cars.index') ? 'style2' : '' }}">
    <!-- Header Lower -->
    <div class="header-lower">
        <div class="container2">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner-container flex justify-space align-center">
                        <!-- Logo Box -->
                        <div class="logo-box flex">
                            <div class="logo">
                                <a href="/">
                                    <svg width="200" height="40" viewBox="0 0 200 40"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <text x="10" y="28" font-family="Arial, sans-serif" font-size="24"
                                            font-weight="bold" fill="#ffffff">
                                            021Auto
                                        </text>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="nav-outer flex align-center">
                            <!-- Main Menu -->
                            <nav class="main-menu show navbar-expand-md">
                                <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                        <li class="{{ request()->path() == '/' ? 'current' : '' }}">
                                            <a href="{{ route('site.index') }}">Home</a>
                                        </li>
                                        <li class="{{ request()->path() == 'cars' || str_starts_with(request()->path(), 'cars/') ? 'current' : '' }}">
                                            <a href="{{ route('cars.index') }}">Deals</a>
                                        </li>
                                        <li class="{{ request()->path() == 'about' ? 'current' : '' }}">
                                            <a href="{{ route('site.about') }}">About</a>
                                        </li>
                                        <li class="{{ request()->path() == 'faq' ? 'current' : '' }}">
                                            <a href="{{ route('site.faq') }}">FAQ</a>
                                        </li>
                                        <li class="testimonial-nav-item">
                                            <a href="{{ route('site.index') }}#testimonials" class="smooth-scroll">Testimonial</a>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                            <!-- /Main Menu -->
                        </div>

                        <div class="header-account flex align-center">
                            <div class="flat-bt-top">
                                <a class="sc-button" href="/credit-app">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Credit App</span>
                                </a>
                                <a class="sc-button" href="/free-quote">
                                    <i class="fas fa-calculator"></i>
                                    <span>Free Quote</span>
                                </a>
                            </div>
                        </div>

                        <div class="mobile-nav-toggler mobile-button">
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Header Lower -->

    <!-- Mobile Menu -->
    <div class="close-btn">
        <span class="icon flaticon-cancel-1"></span>
    </div>
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <nav class="menu-box">
            <div class="nav-logo">
                <a href="/">
                    <svg width="200" height="40" viewBox="0 0 200 40" xmlns="http://www.w3.org/2000/svg">
                        <text x="10" y="28" font-family="Arial, sans-serif" font-size="24" font-weight="bold"
                            fill="#ffffff">
                            021Auto
                        </text>
                    </svg>
                </a>
            </div>
            <div class="bottom-canvas">
                <div class="menu-outer"></div>
                <div class="button-mobi-sell">
                    <a class="sc-button btn-icon center" href="/credit-app">
                        <i class="fas fa-credit-card"></i>
                        <span>Credit App</span>
                    </a>
                    <a class="sc-button btn-icon center" href="/free-quote">
                        <i class="fas fa-calculator"></i>
                        <span>Free Quote</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>
    <!-- /Mobile Menu -->
</header>
<!-- /Main Header -->
