@extends('layouts.site')

@section('content')
    <!-- Banner Section -->
        <section class="tf-banner style-1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="content relative z-2">
                                <div class="heading">
                                    <h1 class="text-color-1">
                                        Buying and selling cars <br> has never been easier!
                                    </h1>
                                    <p class="text-color-1 fs-18 fw-4 lh-22 font">
                                        Leading online car buying and selling platform. helps users buy <br>
                                        cars that are right for them
                                    </p>
                                    <a href="{{  route('cars.index') }}" class="sc-button btn-svg">
                                        <span>Search for your favorite car</span>
                                        <i class="icon-autodeal-next"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Why Choose Us Section -->
            <section class="tf-section section-why-choose-us">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="image-wcs relative">
                                <ul class="icon-list">
                                    <li class="tf-icon-list ani5">
                                        <i class="icon-autodeal-check"></i>
                                        <span class="fs-18 fw-6 lh-25 text-color-2">Proven Expertise</span>
                                    </li>
                                    <li class="tf-icon-list ani4">
                                        <i class="icon-autodeal-check"></i>
                                        <span class="fs-18 fw-6 lh-25 text-color-2">1 million visits per day</span>
                                    </li>
                                    <li class="tf-icon-list ani5">
                                        <i class="icon-autodeal-check"></i>
                                        <span class="fs-18 fw-6 lh-25 text-color-2">7,800 car sellers</span>
                                    </li>
                                </ul>
                                <div class="image-inner1 hover-img-wrap img-style-hover">
                                    <img class="ls-is-cached lazyloaded"
                                         data-src="assets/images/section/wcu-1.jpg"
                                         src="assets/images/section/wcu-1.jpg"
                                         alt="images">
                                </div>
                                <div class="image-inner2">
                                    <img class="ls-is-cached lazyloaded"
                                         data-src="assets/images/section/wcu-2.png"
                                         src="assets/images/section/wcu-2.png"
                                         alt="images">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="content-wcs">
                                <div class="heading-section">
                                    <h2>Why Choose Auto Decar</h2>
                                    <p class="mt-18">
                                        Our experienced team excels in car sales with many years of
                                        successfully navigating the market, delivering informed decisions and optimal
                                        results.
                                    </p>
                                </div>
                                <div class="tf-icon-box-list">
                                    <div class="tf-icon-box style-2">
                                        <div class="icon">
                                            <i class="fas fa-check-circle" style="font-size: 50px; color: currentColor;"></i>
                                        </div>
                                        <div class="content">
                                            <h5><a href="#">Proven Expertise</a></h5>
                                            <p>
                                                Our experienced team excels in car sales with many years of successfully
                                                navigating the market, delivering informed decisions and optimal
                                                results.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="tf-icon-box style-2">
                                        <div class="icon">
                                            <i class="fas fa-tools" style="font-size: 50px; color: currentColor;"></i>
                                        </div>
                                        <div class="content">
                                            <h5><a href="#">Customized Solutions</a></h5>
                                            <p>
                                                We pride ourselves on creating personalized strategies to suit your
                                                unique goals, ensuring a seamless car selling journey.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="tf-icon-box style-2">
                                        <div class="icon">
                                            <i class="fas fa-handshake" style="font-size: 50px; color: currentColor;"></i>
                                        </div>
                                        <div class="content">
                                            <h5><a href="#">Transparent Partnerships</a></h5>
                                            <p>
                                                Transparency is key in our client relationships. We prioritize clear
                                                communication and ethical practices, fostering trust and reliability
                                                throughout.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Team Section -->
            <section class="tf-section3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section center">
                                <h2>Meet Our Agents</h2>
                            </div>
                        </div>

                        <!-- Team Member 1 -->
                        <div class="col-lg-3 col-6">
                            <div class="tf-team box hover-img">
                                <div class="images relative img-style">
                                    <a href="sale-agents-detail.html">
                                        <img class="lazyloaded"
                                             data-src="assets/images/img-box/team1.jpg"
                                             src="assets/images/img-box/team1.jpg"
                                             alt="images">
                                    </a>
                                    <div class="icon-socials">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                                <div class="content flex-two">
                                    <div class="inner">
                                        <h3 class="link-style-1">
                                            <a href="sale-agents-detail.html">Arlene McCoy</a>
                                        </h3>
                                        <p class="text-color-2">Administrative Staff</p>
                                    </div>
                                    <div class="icon-box flex">
                                        <a href="tel:0123456789"><i class="fas fa-phone-alt"></i></a>
                                        <a href="info:themes@gmail"><i class="fas fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 2 -->
                        <div class="col-lg-3 col-6">
                            <div class="tf-team box hover-img">
                                <div class="images relative img-style">
                                    <a href="sale-agents-detail.html">
                                        <img class="lazyloaded"
                                             data-src="assets/images/img-box/team2.jpg"
                                             src="assets/images/img-box/team2.jpg"
                                             alt="images">
                                    </a>
                                    <div class="icon-socials">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                                <div class="content flex-two">
                                    <div class="inner">
                                        <h3 class="link-style-1">
                                            <a href="sale-agents-detail.html">Ronald Richards</a>
                                        </h3>
                                        <p class="text-color-2">Administrative Staff</p>
                                    </div>
                                    <div class="icon-box flex">
                                        <a href="tel:0123456789"><i class="fas fa-phone-alt"></i></a>
                                        <a href="info:themes@gmail"><i class="fas fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 3 -->
                        <div class="col-lg-3 col-6">
                            <div class="tf-team box hover-img">
                                <div class="images relative img-style">
                                    <a href="sale-agents-detail.html">
                                        <img class="lazyloaded"
                                             data-src="assets/images/img-box/team3.jpg"
                                             src="assets/images/img-box/team3.jpg"
                                             alt="images">
                                    </a>
                                    <div class="icon-socials">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                                <div class="content flex-two">
                                    <div class="inner">
                                        <h3 class="link-style-1">
                                            <a href="sale-agents-detail.html">Leslie Alexander</a>
                                        </h3>
                                        <p class="text-color-2">Administrative Staff</p>
                                    </div>
                                    <div class="icon-box flex">
                                        <a href="tel:0123456789"><i class="fas fa-phone-alt"></i></a>
                                        <a href="info:themes@gmail"><i class="fas fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 4 -->
                        <div class="col-lg-3 col-6">
                            <div class="tf-team box hover-img">
                                <div class="images relative img-style">
                                    <a href="sale-agents-detail.html">
                                        <img class="lazyloaded"
                                             data-src="assets/images/img-box/team4.jpg"
                                             src="assets/images/img-box/team4.jpg"
                                             alt="images">
                                    </a>
                                    <div class="icon-socials">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                                <div class="content flex-two">
                                    <div class="inner">
                                        <h3 class="link-style-1">
                                            <a href="sale-agents-detail.html">Cody Fisher</a>
                                        </h3>
                                        <p class="text-color-2">Administrative Staff</p>
                                    </div>
                                    <div class="icon-box flex">
                                        <a href="tel:0123456789"><i class="fas fa-phone-alt"></i></a>
                                        <a href="info:themes@gmail"><i class="fas fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="box-text flex justify-center mt-15 center flex-wrap">
                                <p>Become an agent and get the commission you deserve.</p>
                                <a href="contact.html" class="text-color-3 font-2">Contact us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            @include('site.partials.testimonials-section')
@endsection
