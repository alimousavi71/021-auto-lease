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
                                <a href="{{ route('site.index') }}">
                                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="021 AUTO LEASING" width="200" height="40">
                                </a>
                            </div>
                        </div>

                        <div class="nav-outer flex align-center">
                            <!-- Main Menu -->
                            <nav class="main-menu show navbar-expand-md">
                                <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                        <li class="{{ request()->routeIs('site.index') ? 'current' : '' }}">
                                            <a href="{{ route('site.index') }}">Home</a>
                                        </li>
                                        <li class="{{ request()->routeIs('cars.*') ? 'current' : '' }}">
                                            <a href="{{ route('cars.index') }}">Deals</a>
                                        </li>
                                        <li class="{{ request()->routeIs('site.about') ? 'current' : '' }}">
                                            <a href="{{ route('site.about') }}">About</a>
                                        </li>
                                        <li class="{{ request()->routeIs('site.faq') ? 'current' : '' }}">
                                            <a href="{{ route('site.faq') }}">FAQ</a>
                                        </li>
                                        <li class="{{ request()->routeIs('site.testimonials') ? 'current' : '' }}">
                                            <a href="{{ route('site.testimonials') }}">Testimonials</a>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                            <!-- /Main Menu -->
                        </div>

                        <div class="header-account flex align-center">
                            <div class="flat-bt-top">
                                <a class="sc-button" href="{{ route('credit-application.index') }}">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Credit App</span>
                                </a>
                                <a class="sc-button" href="{{ route('free-quote-request.index') }}">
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
                <a href="{{ route('site.index') }}">
                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="021 AUTO LEASING" width="200" height="40">
                </a>
            </div>
            <div class="bottom-canvas">
                <div class="menu-outer"></div>
                <div class="button-mobi-sell">
                    <a class="sc-button btn-icon center" href="{{ route('credit-application.index') }}">
                        <i class="fas fa-credit-card"></i>
                        <span>Credit App</span>
                    </a>
                    <a class="sc-button btn-icon center" href="{{ route('free-quote-request.index') }}">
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
