<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">


<head>
   @include('site.partials.head')
</head>

<body class="body header-fixed">



    <div class="preload preload-container">
        <div class="middle">
        </div>
    </div>

    <!-- /preload -->

    <div id="wrapper">
        <div id="pagee" class="clearfix">

            @include('site.partials.navigation')

            @include('site.partials.slider')


            @include('site.partials.listing-widget')

            <!-- widget -->
            <section class="tf-section3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section center w-560  m0-auto wow fadeInUpSmall" data-wow-delay="0.2s"
                                data-wow-duration="1000ms">
                                <h2>Search for your favorite car or sell your car on AutoDecar</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="tf-icon-box style-3 mg-42">
                                <div class="inner-wrap flex-three">
                                    <div class="icon">
                                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M14.9062 19.3124L10.125 18.2812C8.8125 17.9999 7.59375 19.0312 7.59375 20.3437V22.3124C7.59375 23.9062 8.71875 24.2812 10.3125 24.2812H15.75C17.0625 24.2812 17.5312 23.7187 17.5312 22.9687V22.6874C17.625 21.0937 16.5 19.6874 14.9062 19.3124ZM9.375 22.4062V20.3437C9.375 20.1562 9.5625 19.9687 9.75 20.0624L14.5312 21.0937C15.1875 21.2812 15.6562 21.8437 15.75 22.4999C13.3125 22.4062 9.65625 22.4999 9.375 22.4062ZM21.1875 25.2187H33C33.4688 25.2187 33.9375 24.8437 33.9375 24.2812C33.9375 23.7187 33.5625 23.3437 33 23.3437H21.1875C20.7188 23.3437 20.25 23.7187 20.25 24.2812C20.25 24.8437 20.7188 25.2187 21.1875 25.2187Z"
                                                fill="CurrentColor"></path>
                                            <path
                                                d="M59.5312 55.2188L52.9688 44.7188C57.1875 40.4062 58.125 33.6562 54.75 28.4062C53.7188 26.8125 52.4062 25.4062 50.8125 24.375V19.5C50.8125 17.9062 50.3438 16.2188 49.3125 14.8125H51.6562C53.0625 14.8125 54.1875 13.6875 54.1875 12.2812V11.25C54.1875 9.84375 53.0625 8.71875 51.6562 8.71875H50.0625C48.5625 8.71875 47.25 9.46875 46.3125 10.6875L42.6562 3.1875C41.9062 1.3125 40.125 0 38.0625 0H16.125C14.0625 0 12.2812 1.21875 11.5312 3.09375L7.875 10.6875C7.03125 9.46875 5.625 8.71875 4.125 8.71875H2.53125C1.125 8.71875 0 9.84375 0 11.25V12.2812C0 13.6875 1.125 14.8125 2.53125 14.8125H4.875C3.84375 16.125 3.375 17.8125 3.375 19.5V25.125C3.375 27.2812 4.125 29.3438 5.625 31.125V35.3438C5.625 37.2188 7.125 38.7188 9 38.7188H12.4688C14.3438 38.7188 15.8438 37.2188 15.8438 35.3438V33.6562H30.2812C29.9062 36.6562 30.4688 39.75 32.1562 42.4688C35.4375 47.7188 41.8125 49.9688 47.625 48L54.1875 58.5C55.125 60 57 60.375 58.5 59.5312C60 58.5938 60.375 56.7188 59.5312 55.2188ZM50.0625 10.5938H51.6562C52.0312 10.5938 52.3125 10.875 52.3125 11.25V12.2812C52.3125 12.6562 52.0312 12.9375 51.6562 12.9375H47.625C47.5312 12.8438 47.4375 12.6562 47.25 12.4688C47.5312 12.2812 48.1875 10.5938 50.0625 10.5938ZM13.2188 3.84375C13.6875 2.625 14.8125 1.875 16.125 1.875H38.0625C39.375 1.875 40.5 2.625 41.0625 3.9375C41.4375 4.6875 45.2812 12.75 45.75 13.4062H8.53125C8.90625 12.75 8.53125 13.5938 13.2188 3.84375ZM1.875 12.2812V11.25C1.875 10.875 2.15625 10.5938 2.53125 10.5938H4.125C5.0625 10.5938 5.90625 11.0625 6.375 11.8125L6.84375 12.5625C6.75 12.75 6.65625 12.8438 6.46875 13.0312H2.53125C2.15625 12.9375 1.875 12.6562 1.875 12.2812ZM14.0625 35.25C14.0625 36.0938 13.4062 36.75 12.5625 36.75H9C8.15625 36.75 7.5 36.0938 7.5 35.25V32.5312C8.625 33.1875 9.9375 33.5625 11.25 33.5625H14.0625V35.25ZM11.1562 31.7813C7.6875 31.7813 5.15625 28.5 5.15625 25.0312V19.4062C5.15625 17.8125 5.8125 16.3125 6.9375 15.0938H47.1562C48.375 16.3125 48.9375 17.8125 48.9375 19.4062V23.25C48.1875 22.875 47.3438 22.5938 46.5938 22.4062V20.25C46.5938 18.8438 45.2812 17.9062 44.0625 18.1875L39.2812 19.2188C37.7812 19.5938 36.6562 20.9062 36.6562 22.5C36.6562 22.6875 36.5625 23.25 37.0312 23.7188L36.4688 24C35.1562 24.8438 34.125 25.7812 33.1875 26.9062H21.1875C20.7188 26.9062 20.25 27.2812 20.25 27.8438C20.25 28.4062 20.625 28.7812 21.1875 28.7812H31.875C31.3125 29.7188 30.9375 30.75 30.6562 31.6875H11.1562V31.7813ZM40.5 22.5H38.4375C38.5312 21.8438 39 21.2812 39.6562 21.1875C39.75 21.1875 39.75 21.1875 39.6562 21.1875L44.5312 20.1562C44.7188 20.1562 44.9062 20.25 44.9062 20.4375V22.3125C43.4062 22.0312 41.9062 22.125 40.5 22.5ZM33.75 41.4375C30.375 36.0938 32.0625 28.9688 37.4062 25.5938C42.75 22.2188 49.875 23.9062 53.25 29.25C56.625 34.5938 54.9375 41.7188 49.5938 45.0938C44.1562 48.4688 37.125 46.875 33.75 41.4375ZM57.5625 57.9375C57 58.3125 56.1562 58.125 55.7812 57.5625L49.4062 47.3438C49.7812 47.1562 50.1562 46.9688 50.5312 46.6875C50.9062 46.5 51.2812 46.2188 51.5625 45.9375L57.9375 56.1562C58.3125 56.8125 58.125 57.5625 57.5625 57.9375Z"
                                                fill="CurrentColor"></path>
                                        </svg>
                                    </div>
                                    <h3><a href="#">Are you looking for a car?</a></h3>

                                </div>

                                <div class="content">

                                    <p>Save time and effort as you no longer need to visit multiple stores to find the
                                        right car.</p>
                                    <div class="meta style">
                                        <a href="#" class="sc-button btn-svg btn-55">
                                            <span>Find cars</span>
                                            <i class="icon-autodeal-search"></i>
                                        </a>
                                    </div>

                                </div>


                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="image">
                                <img class="lazyload w-100" data-src="assets/images/img-box/find-car-1.png"
                                    src="assets/images/img-box/find-car-1.png" alt="images">

                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="tf-icon-box style-3 mg-42">
                                <div class="inner-wrap flex-three">
                                    <div class="icon">
                                        <svg width="58" height="60" viewBox="0 0 58 60" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M15.9688 39.5624L10.9062 38.4374C9.5 38.1562 8.28125 39.1874 8.28125 40.5937V42.7499C8.28125 44.4374 9.59375 44.7187 11.1875 44.8124H17C18.0312 44.8124 18.875 44.4374 18.875 43.4062V43.1249C18.7812 41.3437 17.6562 39.9374 15.9688 39.5624ZM10.0625 42.8437V40.4999C10.0625 40.2187 10.25 40.0312 10.5313 40.1249L15.6875 41.2499C16.4375 41.4374 17 42.0937 17.0937 42.8437C16.9062 42.9374 10.1563 42.9374 10.0625 42.8437ZM47.0938 38.4374L41.9375 39.5624C40.25 39.9374 39.125 41.3437 39.125 43.0312C39.125 43.1249 38.9375 44.3437 40.25 44.6249C40.9062 44.8124 45.125 44.7187 46.9062 44.7187C48.5 44.7187 49.7187 44.3437 49.7187 42.6562V40.4999C49.8125 39.1874 48.5 38.1562 47.0938 38.4374ZM47.9375 42.8437C47.6562 42.9374 41.0938 42.9374 41 42.9374C41.0938 42.1874 41.5625 41.5312 42.3125 41.3437L47.4688 40.2187C47.75 40.1249 47.9375 40.3124 47.9375 40.5937V42.8437ZM35.2812 43.8749H22.7187C22.25 43.8749 21.7812 44.2499 21.7812 44.8124C21.7812 45.3749 22.1562 45.7499 22.7187 45.7499H35.2812C35.75 45.7499 36.2188 45.3749 36.2188 44.8124C36.2188 44.2499 35.8438 43.8749 35.2812 43.8749ZM35.2812 47.7187H22.7187C22.25 47.7187 21.7812 48.0937 21.7812 48.6562C21.7812 49.2187 22.1562 49.5937 22.7187 49.5937H35.2812C35.75 49.5937 36.2188 49.2187 36.2188 48.6562C36.2188 48.0937 35.8438 47.7187 35.2812 47.7187Z"
                                                fill="CurrentColor"></path>
                                            <path
                                                d="M55.25 28.3125H53.5625C51.9688 28.3125 50.4688 29.0625 49.625 30.4688L47.9375 27.0938C52.8125 24.8438 56.1875 19.9688 56.1875 14.25C56.0938 6.375 49.7188 0 41.9375 0C34.1562 0 27.7812 6.375 27.7812 14.1562C27.7812 15.8438 28.0625 17.4375 28.625 18.9375H17.2812C15.125 18.9375 13.1562 20.25 12.4062 22.2188L8.46875 30.375C7.625 29.0625 6.125 28.2188 4.53125 28.2188H2.75C1.34375 28.2188 0.125 29.4375 0.125 30.8438V31.9687C0.125 33.375 1.25 34.5938 2.75 34.5938H5.46875C4.34375 36 3.78125 37.7812 3.78125 39.6562V45.6562C3.78125 47.9062 4.625 50.1562 6.21875 52.0312V56.5312C6.21875 58.5 7.8125 60 9.6875 60H13.4375C15.4062 60 16.9062 58.4062 16.9062 56.5312V54.75H41V56.5312C41 58.5 42.5938 60 44.4688 60H48.2188C50.1875 60 51.6875 58.4062 51.6875 56.5312V52.0312C53.2812 50.25 54.125 48.0938 54.125 45.75V39.75C54.125 38.625 53.8438 37.4062 53.375 36.375C53.0938 35.8125 52.8125 35.25 52.3438 34.6875H55.25C56.6562 34.6875 57.875 33.5625 57.875 32.0625V30.9375C57.7812 29.4375 56.6562 28.3125 55.25 28.3125ZM41.9375 1.875C48.7812 1.875 54.3125 7.40625 54.3125 14.1562C54.3125 20.9062 48.7812 26.4375 42.0312 26.4375C35.2812 26.4375 29.75 20.9062 29.75 14.1562C29.75 7.40625 35.1875 1.875 41.9375 1.875ZM14.0938 22.9688C14.5625 21.6562 15.875 20.8125 17.2812 20.8125H29.4688C31.8125 25.3125 36.5 28.3125 41.9375 28.3125C43.4375 28.3125 44.8438 28.125 46.1562 27.6562C46.25 27.75 48.5 32.5312 48.875 33.1875H9.03125C9.40625 32.625 8.84375 33.9375 14.0938 22.9688ZM2 31.9687V30.8438C2 30.375 2.375 30 2.75 30H4.4375C6.5 30 7.25 31.875 7.4375 32.1562C7.34375 32.3438 7.15625 32.5312 7.0625 32.7188H2.75C2.375 32.7188 2 32.4375 2 31.9687ZM15.125 56.4375C15.125 57.375 14.375 58.125 13.4375 58.125H9.6875C8.75 58.125 8 57.375 8 56.4375V53.4375C9.21875 54.1875 10.625 54.5625 12.0312 54.5625H15.125V56.4375ZM48.3125 58.125H44.5625C43.625 58.125 42.875 57.375 42.875 56.4375V54.6562H45.9687C47.375 54.6562 48.7812 54.2812 50 53.5312V56.5312C50 57.375 49.25 58.125 48.3125 58.125ZM52.4375 45.5625C52.4375 49.3125 49.7187 52.7812 45.9687 52.7812H12.0312C8.28125 52.7812 5.5625 49.2188 5.5625 45.5625V39.5625C5.5625 37.875 6.21875 36.1875 7.53125 34.9688H50.5625C51.125 35.5312 51.5938 36.1875 51.9688 36.9375C52.3438 37.7812 52.5312 38.7188 52.5312 39.5625V45.5625H52.4375ZM56 31.9687C56 32.4375 55.625 32.7188 55.25 32.7188H50.9375C50.75 32.5312 50.6562 32.3438 50.5625 32.1562C50.8438 31.875 51.5 30 53.5625 30H55.25C55.7188 30 56 30.375 56 30.75V31.9687Z"
                                                fill="CurrentColor"></path>
                                            <path
                                                d="M39.125 17.9062C39.125 17.4375 38.75 16.9687 38.1875 16.9687C37.625 16.9687 37.25 17.3437 37.25 17.9062C37.25 20.1562 38.8438 22.0312 41 22.4062V23.625C41 24.0938 41.375 24.5625 41.9375 24.5625C42.5 24.5625 42.875 24.1875 42.875 23.625V22.4062C45.0312 21.9375 46.625 20.1562 46.625 17.9062C46.625 15.6562 45.0312 13.7812 42.875 13.4062V7.78125C44 8.15625 44.75 9.1875 44.75 10.4062C44.75 10.875 45.125 11.3438 45.6875 11.3438C46.25 11.3438 46.625 10.9688 46.625 10.4062C46.625 8.15625 45.0312 6.28125 42.875 5.90625V4.6875C42.875 4.21875 42.5 3.75 41.9375 3.75C41.375 3.75 41 4.125 41 4.6875V5.90625C38.8438 6.375 37.25 8.15625 37.25 10.4062C37.25 12.6562 38.8438 14.5312 41 14.9062V20.4375C39.9688 20.1562 39.125 19.125 39.125 17.9062ZM44.75 17.9062C44.75 19.125 43.9062 20.1562 42.875 20.5312V15.2812C44 15.5625 44.75 16.6875 44.75 17.9062ZM39.125 10.4062C39.125 9.1875 39.9688 8.15625 41 7.78125V13.125C39.9688 12.6562 39.125 11.625 39.125 10.4062Z"
                                                fill="CurrentColor"></path>
                                        </svg>
                                    </div>
                                    <h3><a href="#">Do you want to sell a car?</a></h3>
                                </div>

                                <div class="content">
                                    <p>Find your perfect car match and sell your car quickly with our user-friendly
                                        online service.</p>
                                    <div class="meta style">
                                        <a href="#" class="sc-button btn-svg btn-55">
                                            <span>Sell a car</span>
                                            <i class="icon-autodeal-next"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </section>

            <!-- widegt List car -->
            <section class="tf-section3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section flex align-center justify-space flex-wrap gap-20">
                                <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">Used Cars
                                    by Budget</h2>
                                <a href="listing-grid.html" class="tf-btn-arrow wow fadeInUpSmall" data-wow-delay="0.2s"
                                    data-wow-duration="1000ms">View all<i class="icon-autodeal-btn-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="flat-tabs themesflat-tabs">
                                <div class="box-tab center">
                                    <ul class="menu-tab tab-title style flex ">
                                        <li class="item-title active ">
                                            <h5 class="inner">Popular</h5>
                                        </li>
                                        <li class="item-title">
                                            <h5 class="inner">Upcoming</h5>
                                        </li>
                                        <li class="item-title">
                                            <h5 class="inner ">Latest</h5>
                                        </li>
                                    </ul>
                                </div>
                                <div class="content-tab">
                                    <div class="content-inner tab-content">
                                        <div dir="ltr" class="swiper-container tf-sw-mobile3 ">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car16.jpg"
                                                                    src="assets/images/car-list/car16.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car17.jpg"
                                                                    src="assets/images/car-list/car17.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt1.jpg"
                                                                        src="assets/images/author/avt1.jpg" alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car14.jpg"
                                                                    src="assets/images/car-list/car14.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Miles,
                                                                        Esther</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car15.jpg"
                                                                    src="assets/images/car-list/car15.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm2.jpg"
                                                                        src="assets/images/author/avt-cm2.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Black,
                                                                        Marvin</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car16.jpg"
                                                                    src="assets/images/car-list/car16.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car17.jpg"
                                                                    src="assets/images/car-list/car17.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt1.jpg"
                                                                        src="assets/images/author/avt1.jpg" alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car14.jpg"
                                                                    src="assets/images/car-list/car14.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Miles,
                                                                        Esther</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car15.jpg"
                                                                    src="assets/images/car-list/car15.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm2.jpg"
                                                                        src="assets/images/author/avt-cm2.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Black,
                                                                        Marvin</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-button-next style-2"></div>
                                        <div class="swiper-button-prev style-2"></div>
                                    </div>
                                    <div class="content-inner tab-content">
                                        <div dir="ltr" class="swiper-container tf-sw-mobile3 ">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car16.jpg"
                                                                    src="assets/images/car-list/car16.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car17.jpg"
                                                                    src="assets/images/car-list/car17.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt1.jpg"
                                                                        src="assets/images/author/avt1.jpg" alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car14.jpg"
                                                                    src="assets/images/car-list/car14.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Miles,
                                                                        Esther</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car15.jpg"
                                                                    src="assets/images/car-list/car15.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm2.jpg"
                                                                        src="assets/images/author/avt-cm2.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Black,
                                                                        Marvin</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car16.jpg"
                                                                    src="assets/images/car-list/car16.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car17.jpg"
                                                                    src="assets/images/car-list/car17.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt1.jpg"
                                                                        src="assets/images/author/avt1.jpg" alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car14.jpg"
                                                                    src="assets/images/car-list/car14.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Miles,
                                                                        Esther</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car15.jpg"
                                                                    src="assets/images/car-list/car15.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm2.jpg"
                                                                        src="assets/images/author/avt-cm2.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Black,
                                                                        Marvin</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-button-next style-2"></div>
                                        <div class="swiper-button-prev style-2"></div>
                                    </div>
                                    <div class="content-inner tab-content">
                                        <div dir="ltr" class="swiper-container tf-sw-mobile3 ">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car16.jpg"
                                                                    src="assets/images/car-list/car16.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car17.jpg"
                                                                    src="assets/images/car-list/car17.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt1.jpg"
                                                                        src="assets/images/author/avt1.jpg" alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car14.jpg"
                                                                    src="assets/images/car-list/car14.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Miles,
                                                                        Esther</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car15.jpg"
                                                                    src="assets/images/car-list/car15.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm2.jpg"
                                                                        src="assets/images/author/avt-cm2.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Black,
                                                                        Marvin</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car16.jpg"
                                                                    src="assets/images/car-list/car16.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car17.jpg"
                                                                    src="assets/images/car-list/car17.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt1.jpg"
                                                                        src="assets/images/author/avt1.jpg" alt="image">
                                                                    <span class="font text-color-2 fw-5">Kathryn
                                                                        Murphy</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car14.jpg"
                                                                    src="assets/images/car-list/car14.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                                        src="assets/images/author/avt-cm3.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Miles,
                                                                        Esther</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="box-car-list hv-one">
                                                        <div class="image-group relative ">
                                                            <div class="top flex-two">
                                                                <ul class="d-flex gap-8">
                                                                    <li class="flag-tag success">Featured</li>
                                                                    <li class="flag-tag style-1">
                                                                        <div class="icon">
                                                                            <svg width="16" height="13"
                                                                                viewBox="0 0 16 13" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                                    stroke="white" stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </svg>
                                                                        </div>
                                                                        6
                                                                    </li>
                                                                </ul>
                                                                <div class="year flag-tag">2024</div>
                                                            </div>
                                                            <ul class="change-heart flex">
                                                                <li class="box-icon w-32">
                                                                    <a data-bs-toggle="offcanvas"
                                                                        data-bs-target="#offcanvasBottom"
                                                                        aria-controls="offcanvasBottom" class="icon">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                                <li class="box-icon w-32">
                                                                    <a href="my-favorite.html" class="icon">
                                                                        <svg width="18" height="16" viewBox="0 0 18 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                                stroke="CurrentColor" stroke-width="1.5"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            <div class="img-style">
                                                                <img class="lazyload"
                                                                    data-src="assets/images/car-list/car15.jpg"
                                                                    src="assets/images/car-list/car15.jpg" alt="image">
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <div class="text-address">
                                                                <p class="text-color-3 font">Sedan</p>
                                                            </div>
                                                            <h5 class="link-style-1">
                                                                <a href="listing-detail-v2.html">2017 BMV X1 xDrive 20d
                                                                    xline</a>
                                                            </h5>
                                                            <div class="icon-box flex flex-wrap">
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-km1"></i>
                                                                    <span>72,491 kms</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-diesel"></i>
                                                                    <span>Diesel</span>
                                                                </div>
                                                                <div class="icons flex-three">
                                                                    <i class="icon-autodeal-automatic"></i>
                                                                    <span>Automatic</span>
                                                                </div>
                                                            </div>
                                                            <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000
                                                            </div>
                                                            <div class="days-box flex justify-space align-center">
                                                                <div class="img-author">
                                                                    <img class="lazyload"
                                                                        data-src="assets/images/author/avt-cm2.jpg"
                                                                        src="assets/images/author/avt-cm2.jpg"
                                                                        alt="image">
                                                                    <span class="font text-color-2 fw-5">Black,
                                                                        Marvin</span>
                                                                </div>
                                                                <a href="listing-detail-v2.html" class="view-car">View
                                                                    car</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-button-next style-2"></div>
                                        <div class="swiper-button-prev style-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- widegt loan-calculator -->
            <section class="loan-calculator inner-7">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading center">
                                <h2 class="text-color-1 wow fadeInUpSmall" data-wow-delay="0.2s"
                                    data-wow-duration="1000ms">Why Choose Auto Decar</h2>
                                <p class="text-color-1 wow fadeInUpSmall" data-wow-delay="0.2s"
                                    data-wow-duration="1000ms">Our experienced team excels in car sales with many years
                                    of successfully navigating the market, delivering informed decisions and optimal
                                    results.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tf-section3">
                <div class="container">
                    <div class="row  section-icon-list z-2 relative">
                        <div class="col-lg-12">
                            <div class="swiper-container overflow-visible tf-sw-mobile4" data-preview="4"
                                data-space="30">
                                <div class="swiper-wrapper grid-sw-4">
                                    <div class="swiper-slide">
                                        <div class="tf-icon-box style-1">
                                            <div class="icon">
                                                <svg width="60" height="60" viewBox="0 0 60 60" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M14.9062 19.3124L10.125 18.2812C8.8125 17.9999 7.59375 19.0312 7.59375 20.3437V22.3124C7.59375 23.9062 8.71875 24.2812 10.3125 24.2812H15.75C17.0625 24.2812 17.5312 23.7187 17.5312 22.9687V22.6874C17.625 21.0937 16.5 19.6874 14.9062 19.3124ZM9.375 22.4062V20.3437C9.375 20.1562 9.5625 19.9687 9.75 20.0624L14.5312 21.0937C15.1875 21.2812 15.6562 21.8437 15.75 22.4999C13.3125 22.4062 9.65625 22.4999 9.375 22.4062ZM21.1875 25.2187H33C33.4688 25.2187 33.9375 24.8437 33.9375 24.2812C33.9375 23.7187 33.5625 23.3437 33 23.3437H21.1875C20.7188 23.3437 20.25 23.7187 20.25 24.2812C20.25 24.8437 20.7188 25.2187 21.1875 25.2187Z"
                                                        fill="CurrentColor" />
                                                    <path
                                                        d="M59.5312 55.2188L52.9688 44.7188C57.1875 40.4062 58.125 33.6562 54.75 28.4062C53.7188 26.8125 52.4062 25.4062 50.8125 24.375V19.5C50.8125 17.9062 50.3438 16.2188 49.3125 14.8125H51.6562C53.0625 14.8125 54.1875 13.6875 54.1875 12.2812V11.25C54.1875 9.84375 53.0625 8.71875 51.6562 8.71875H50.0625C48.5625 8.71875 47.25 9.46875 46.3125 10.6875L42.6562 3.1875C41.9062 1.3125 40.125 0 38.0625 0H16.125C14.0625 0 12.2812 1.21875 11.5312 3.09375L7.875 10.6875C7.03125 9.46875 5.625 8.71875 4.125 8.71875H2.53125C1.125 8.71875 0 9.84375 0 11.25V12.2812C0 13.6875 1.125 14.8125 2.53125 14.8125H4.875C3.84375 16.125 3.375 17.8125 3.375 19.5V25.125C3.375 27.2812 4.125 29.3438 5.625 31.125V35.3438C5.625 37.2188 7.125 38.7188 9 38.7188H12.4688C14.3438 38.7188 15.8438 37.2188 15.8438 35.3438V33.6562H30.2812C29.9062 36.6562 30.4688 39.75 32.1562 42.4688C35.4375 47.7188 41.8125 49.9688 47.625 48L54.1875 58.5C55.125 60 57 60.375 58.5 59.5312C60 58.5938 60.375 56.7188 59.5312 55.2188ZM50.0625 10.5938H51.6562C52.0312 10.5938 52.3125 10.875 52.3125 11.25V12.2812C52.3125 12.6562 52.0312 12.9375 51.6562 12.9375H47.625C47.5312 12.8438 47.4375 12.6562 47.25 12.4688C47.5312 12.2812 48.1875 10.5938 50.0625 10.5938ZM13.2188 3.84375C13.6875 2.625 14.8125 1.875 16.125 1.875H38.0625C39.375 1.875 40.5 2.625 41.0625 3.9375C41.4375 4.6875 45.2812 12.75 45.75 13.4062H8.53125C8.90625 12.75 8.53125 13.5938 13.2188 3.84375ZM1.875 12.2812V11.25C1.875 10.875 2.15625 10.5938 2.53125 10.5938H4.125C5.0625 10.5938 5.90625 11.0625 6.375 11.8125L6.84375 12.5625C6.75 12.75 6.65625 12.8438 6.46875 13.0312H2.53125C2.15625 12.9375 1.875 12.6562 1.875 12.2812ZM14.0625 35.25C14.0625 36.0938 13.4062 36.75 12.5625 36.75H9C8.15625 36.75 7.5 36.0938 7.5 35.25V32.5312C8.625 33.1875 9.9375 33.5625 11.25 33.5625H14.0625V35.25ZM11.1562 31.7813C7.6875 31.7813 5.15625 28.5 5.15625 25.0312V19.4062C5.15625 17.8125 5.8125 16.3125 6.9375 15.0938H47.1562C48.375 16.3125 48.9375 17.8125 48.9375 19.4062V23.25C48.1875 22.875 47.3438 22.5938 46.5938 22.4062V20.25C46.5938 18.8438 45.2812 17.9062 44.0625 18.1875L39.2812 19.2188C37.7812 19.5938 36.6562 20.9062 36.6562 22.5C36.6562 22.6875 36.5625 23.25 37.0312 23.7188L36.4688 24C35.1562 24.8438 34.125 25.7812 33.1875 26.9062H21.1875C20.7188 26.9062 20.25 27.2812 20.25 27.8438C20.25 28.4062 20.625 28.7812 21.1875 28.7812H31.875C31.3125 29.7188 30.9375 30.75 30.6562 31.6875H11.1562V31.7813ZM40.5 22.5H38.4375C38.5312 21.8438 39 21.2812 39.6562 21.1875C39.75 21.1875 39.75 21.1875 39.6562 21.1875L44.5312 20.1562C44.7188 20.1562 44.9062 20.25 44.9062 20.4375V22.3125C43.4062 22.0312 41.9062 22.125 40.5 22.5ZM33.75 41.4375C30.375 36.0938 32.0625 28.9688 37.4062 25.5938C42.75 22.2188 49.875 23.9062 53.25 29.25C56.625 34.5938 54.9375 41.7188 49.5938 45.0938C44.1562 48.4688 37.125 46.875 33.75 41.4375ZM57.5625 57.9375C57 58.3125 56.1562 58.125 55.7812 57.5625L49.4062 47.3438C49.7812 47.1562 50.1562 46.9688 50.5312 46.6875C50.9062 46.5 51.2812 46.2188 51.5625 45.9375L57.9375 56.1562C58.3125 56.8125 58.125 57.5625 57.5625 57.9375Z"
                                                        fill="CurrentColor" />
                                                </svg>
                                            </div>
                                            <div class="content">
                                                <h3><a href="#">Browse inventory</a></h3>
                                                <p>Find the ideal car for you and browse our affordable inventory.</p>
                                                <div class="meta style">
                                                    <a href="#" class="btn-button">
                                                        <span>Search inventory</span>
                                                        <i class="icon-autodeal-next"></i>
                                                    </a>
                                                </div>

                                            </div>


                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="tf-icon-box style-1">
                                            <div class="icon">
                                                <svg width="58" height="60" viewBox="0 0 58 60" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M15.9688 39.5624L10.9062 38.4374C9.5 38.1562 8.28125 39.1874 8.28125 40.5937V42.7499C8.28125 44.4374 9.59375 44.7187 11.1875 44.8124H17C18.0312 44.8124 18.875 44.4374 18.875 43.4062V43.1249C18.7812 41.3437 17.6562 39.9374 15.9688 39.5624ZM10.0625 42.8437V40.4999C10.0625 40.2187 10.25 40.0312 10.5313 40.1249L15.6875 41.2499C16.4375 41.4374 17 42.0937 17.0937 42.8437C16.9062 42.9374 10.1563 42.9374 10.0625 42.8437ZM47.0938 38.4374L41.9375 39.5624C40.25 39.9374 39.125 41.3437 39.125 43.0312C39.125 43.1249 38.9375 44.3437 40.25 44.6249C40.9062 44.8124 45.125 44.7187 46.9062 44.7187C48.5 44.7187 49.7187 44.3437 49.7187 42.6562V40.4999C49.8125 39.1874 48.5 38.1562 47.0938 38.4374ZM47.9375 42.8437C47.6562 42.9374 41.0938 42.9374 41 42.9374C41.0938 42.1874 41.5625 41.5312 42.3125 41.3437L47.4688 40.2187C47.75 40.1249 47.9375 40.3124 47.9375 40.5937V42.8437ZM35.2812 43.8749H22.7187C22.25 43.8749 21.7812 44.2499 21.7812 44.8124C21.7812 45.3749 22.1562 45.7499 22.7187 45.7499H35.2812C35.75 45.7499 36.2188 45.3749 36.2188 44.8124C36.2188 44.2499 35.8438 43.8749 35.2812 43.8749ZM35.2812 47.7187H22.7187C22.25 47.7187 21.7812 48.0937 21.7812 48.6562C21.7812 49.2187 22.1562 49.5937 22.7187 49.5937H35.2812C35.75 49.5937 36.2188 49.2187 36.2188 48.6562C36.2188 48.0937 35.8438 47.7187 35.2812 47.7187Z"
                                                        fill="CurrentColor" />
                                                    <path
                                                        d="M55.25 28.3125H53.5625C51.9688 28.3125 50.4688 29.0625 49.625 30.4688L47.9375 27.0938C52.8125 24.8438 56.1875 19.9688 56.1875 14.25C56.0938 6.375 49.7188 0 41.9375 0C34.1562 0 27.7812 6.375 27.7812 14.1562C27.7812 15.8438 28.0625 17.4375 28.625 18.9375H17.2812C15.125 18.9375 13.1562 20.25 12.4062 22.2188L8.46875 30.375C7.625 29.0625 6.125 28.2188 4.53125 28.2188H2.75C1.34375 28.2188 0.125 29.4375 0.125 30.8438V31.9687C0.125 33.375 1.25 34.5938 2.75 34.5938H5.46875C4.34375 36 3.78125 37.7812 3.78125 39.6562V45.6562C3.78125 47.9062 4.625 50.1562 6.21875 52.0312V56.5312C6.21875 58.5 7.8125 60 9.6875 60H13.4375C15.4062 60 16.9062 58.4062 16.9062 56.5312V54.75H41V56.5312C41 58.5 42.5938 60 44.4688 60H48.2188C50.1875 60 51.6875 58.4062 51.6875 56.5312V52.0312C53.2812 50.25 54.125 48.0938 54.125 45.75V39.75C54.125 38.625 53.8438 37.4062 53.375 36.375C53.0938 35.8125 52.8125 35.25 52.3438 34.6875H55.25C56.6562 34.6875 57.875 33.5625 57.875 32.0625V30.9375C57.7812 29.4375 56.6562 28.3125 55.25 28.3125ZM41.9375 1.875C48.7812 1.875 54.3125 7.40625 54.3125 14.1562C54.3125 20.9062 48.7812 26.4375 42.0312 26.4375C35.2812 26.4375 29.75 20.9062 29.75 14.1562C29.75 7.40625 35.1875 1.875 41.9375 1.875ZM14.0938 22.9688C14.5625 21.6562 15.875 20.8125 17.2812 20.8125H29.4688C31.8125 25.3125 36.5 28.3125 41.9375 28.3125C43.4375 28.3125 44.8438 28.125 46.1562 27.6562C46.25 27.75 48.5 32.5312 48.875 33.1875H9.03125C9.40625 32.625 8.84375 33.9375 14.0938 22.9688ZM2 31.9687V30.8438C2 30.375 2.375 30 2.75 30H4.4375C6.5 30 7.25 31.875 7.4375 32.1562C7.34375 32.3438 7.15625 32.5312 7.0625 32.7188H2.75C2.375 32.7188 2 32.4375 2 31.9687ZM15.125 56.4375C15.125 57.375 14.375 58.125 13.4375 58.125H9.6875C8.75 58.125 8 57.375 8 56.4375V53.4375C9.21875 54.1875 10.625 54.5625 12.0312 54.5625H15.125V56.4375ZM48.3125 58.125H44.5625C43.625 58.125 42.875 57.375 42.875 56.4375V54.6562H45.9687C47.375 54.6562 48.7812 54.2812 50 53.5312V56.5312C50 57.375 49.25 58.125 48.3125 58.125ZM52.4375 45.5625C52.4375 49.3125 49.7187 52.7812 45.9687 52.7812H12.0312C8.28125 52.7812 5.5625 49.2188 5.5625 45.5625V39.5625C5.5625 37.875 6.21875 36.1875 7.53125 34.9688H50.5625C51.125 35.5312 51.5938 36.1875 51.9688 36.9375C52.3438 37.7812 52.5312 38.7188 52.5312 39.5625V45.5625H52.4375ZM56 31.9687C56 32.4375 55.625 32.7188 55.25 32.7188H50.9375C50.75 32.5312 50.6562 32.3438 50.5625 32.1562C50.8438 31.875 51.5 30 53.5625 30H55.25C55.7188 30 56 30.375 56 30.75V31.9687Z"
                                                        fill="CurrentColor" />
                                                    <path
                                                        d="M39.125 17.9062C39.125 17.4375 38.75 16.9687 38.1875 16.9687C37.625 16.9687 37.25 17.3437 37.25 17.9062C37.25 20.1562 38.8438 22.0312 41 22.4062V23.625C41 24.0938 41.375 24.5625 41.9375 24.5625C42.5 24.5625 42.875 24.1875 42.875 23.625V22.4062C45.0312 21.9375 46.625 20.1562 46.625 17.9062C46.625 15.6562 45.0312 13.7812 42.875 13.4062V7.78125C44 8.15625 44.75 9.1875 44.75 10.4062C44.75 10.875 45.125 11.3438 45.6875 11.3438C46.25 11.3438 46.625 10.9688 46.625 10.4062C46.625 8.15625 45.0312 6.28125 42.875 5.90625V4.6875C42.875 4.21875 42.5 3.75 41.9375 3.75C41.375 3.75 41 4.125 41 4.6875V5.90625C38.8438 6.375 37.25 8.15625 37.25 10.4062C37.25 12.6562 38.8438 14.5312 41 14.9062V20.4375C39.9688 20.1562 39.125 19.125 39.125 17.9062ZM44.75 17.9062C44.75 19.125 43.9062 20.1562 42.875 20.5312V15.2812C44 15.5625 44.75 16.6875 44.75 17.9062ZM39.125 10.4062C39.125 9.1875 39.9688 8.15625 41 7.78125V13.125C39.9688 12.6562 39.125 11.625 39.125 10.4062Z"
                                                        fill="CurrentColor" />
                                                </svg>
                                            </div>
                                            <div class="content">
                                                <h3><a href="#">Get An Offer</a></h3>
                                                <p>What's your car worth? Get the best value for your vehicle.</p>
                                                <div class="meta style">
                                                    <a href="#" class="btn-button">
                                                        <span>Get trade-in Value</span>
                                                        <i class="icon-autodeal-next"></i>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="tf-icon-box style-1">
                                            <div class="icon">
                                                <svg width="60" height="60" viewBox="0 0 60 60" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10.2187 11.3438L10.9688 11.4375C10.5938 11.9062 10.4062 12.5625 10.5 13.2188L11.0625 22.3125C11.1563 23.1562 11.625 23.9062 12.2813 24.2812V25.7812C12.2813 27.0938 13.3125 28.125 14.625 28.125H18.5625C19.875 28.125 20.9062 27.0938 20.9062 25.7812V24.6562H36.6562V25.7812C36.6562 27.0938 37.6875 28.125 39 28.125H42.9375C44.25 28.125 45.2812 27.0938 45.2812 25.7812V24.0938C45.8438 23.625 46.2188 23.0625 46.2188 22.3125L46.7812 13.2188C46.875 12.5625 46.5938 12 46.3125 11.4375L47.1562 11.3438C48.6562 11.1562 49.875 9.84375 49.7812 8.15625C49.5937 6.75 48.375 5.71875 46.9687 5.625H44.625C43.875 5.625 43.125 5.90625 42.5625 6.46875C41.9062 4.96875 41.0625 3.5625 40.3125 2.34375C39.4688 0.9375 37.875 0 36.2812 0H21.1875C19.5 0 18 0.84375 17.0625 2.34375C16.125 3.84375 15.4688 5.0625 14.8125 6.46875C14.3438 5.90625 13.5938 5.625 12.8438 5.625L10.5 5.71875C8.90625 5.71875 7.6875 7.03125 7.6875 8.53125C7.6875 9.9375 8.8125 11.25 10.2187 11.3438ZM14.7188 10.5H42.6562C42.9375 10.875 43.2188 11.1562 43.5 11.4375C39.9375 12.0938 37.6875 13.875 36.375 15.5625C35.7187 16.4062 34.7812 16.7812 33.8437 16.7812H23.4375C22.5 16.7812 21.5625 16.3125 20.9062 15.5625C19.5937 13.9688 17.3438 12.0938 13.7812 11.4375C14.1562 11.1562 14.4375 10.7812 14.7188 10.5ZM43.7812 22.875H13.5938C13.2188 22.875 12.8438 22.5938 12.8438 22.2188L12.5625 17.5312C12.8438 17.5312 16.5938 19.7812 19.3125 16.5C20.3438 17.7188 21.5625 18.6562 23.4375 18.6562H33.9375C35.7188 18.6562 36.9375 17.8125 38.0625 16.5C39.375 18.0938 41.625 18.75 43.5938 18L44.7188 17.5312L44.4375 22.2188C44.5312 22.5938 44.1562 22.875 43.7812 22.875ZM18 15.1875C16.125 17.7188 13.125 15.6562 12.4688 15.5625L12.375 13.125C14.9062 13.2188 16.6875 14.1563 18 15.1875ZM45 13.125L44.9062 15.5625C44.25 15.6562 41.25 17.7188 39.375 15.1875C40.6875 14.1563 42.4688 13.2188 45 13.125ZM19.125 25.875C19.125 26.1562 18.8437 26.4375 18.5625 26.4375H14.625C14.3438 26.4375 14.0625 26.1562 14.0625 25.875V24.75H19.0312V25.875H19.125ZM43.0312 26.3438H39.0938C38.8125 26.3438 38.5312 26.0625 38.5312 25.7812V24.6562H43.5V25.7812C43.5 26.1562 43.3125 26.3438 43.0312 26.3438ZM44.625 7.5H46.9687C47.5312 7.5 48 7.875 48 8.34375C48 8.4375 48.0938 9.375 47.0625 9.46875L44.625 9.75C43.5 8.625 43.7812 8.4375 43.7812 8.34375C43.5938 7.875 44.0625 7.5 44.625 7.5ZM18.6562 3.28125C19.125 2.4375 20.1563 1.875 21.1875 1.875H36.2812C37.3125 1.875 38.25 2.4375 38.8125 3.28125C40.875 6.75 40.7812 6.84375 41.625 8.71875H15.8438C16.6875 6.75 16.5 6.75 18.6562 3.28125ZM10.5 7.5H12.8438C13.9688 7.40625 13.6875 8.625 13.7812 8.71875C13.5 9.1875 13.2188 9.5625 12.8438 9.84375L10.4063 9.5625C9.84375 9.46875 9.375 9.09375 9.375 8.53125C9.5625 8.4375 9.5625 7.59375 10.5 7.5Z"
                                                        fill="CurrentColor" />
                                                    <path
                                                        d="M58.6875 26.4374C56.9062 23.9062 53.25 23.9999 51.5625 26.2499L39 39.5624C38.1562 37.7812 36.375 36.5624 34.4062 36.5624H23.25C22.2188 36.5624 21.2812 36.3749 20.3438 35.9062C15.6563 33.6562 10.0312 34.3124 6 37.6874L0.84375 41.9999C0.46875 42.2812 0.375 42.9374 0.75 43.3124C1.03125 43.6874 1.6875 43.7812 2.0625 43.4062L7.21875 39.0937C10.6875 36.1874 15.5625 35.6249 19.5938 37.5937C20.7188 38.1562 22.0312 38.4374 23.3438 38.4374H34.5C36.1875 38.4374 37.7812 39.7499 37.7812 41.7187C37.7812 43.4999 36.4688 44.9062 34.6875 44.9062H22.5938C22.125 44.9062 21.6562 45.2812 21.6562 45.8437C21.6562 46.4062 22.0312 46.7812 22.5938 46.7812H34.5C37.125 46.7812 39.375 44.7187 39.375 41.8124L52.9688 27.4687C54 26.0624 56.1562 26.0624 57.1875 27.5624C57.8438 28.4999 57.8438 29.8124 57.0938 30.7499L46.4062 44.8124C39.1875 54.3749 26.8125 57.1874 16.2187 53.9062C13.3125 52.9687 8.71875 53.6249 6 55.2187L0.9375 58.3124C0.46875 58.5937 0.375 59.1562 0.65625 59.5312C0.84375 59.9999 1.40625 60.0937 1.875 59.8124L7.125 56.7187C9.375 55.3124 13.4062 54.8437 15.8438 55.5937C27.0938 59.0624 40.2188 56.0624 48 45.8437L58.6875 31.7812C59.8125 30.1874 59.8125 28.0312 58.6875 26.4374Z"
                                                        fill="CurrentColor" />
                                                </svg>
                                            </div>
                                            <div class="content">
                                                <h3><a href="#">Apply For Financing</a></h3>
                                                <p>Fill out our credit approval form for your next used vehicle loan.
                                                </p>
                                                <div class="meta style">
                                                    <a href="#" class="btn-button">
                                                        <span>Apply Now</span>
                                                        <i class="icon-autodeal-next"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="tf-icon-box style-1">
                                            <div class="icon">
                                                <svg width="60" height="60" viewBox="0 0 60 60" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M41.2502 26.3437C39.094 24.1875 35.6252 24.375 34.5002 25.125L33.094 23.7187L34.7815 22.0312C36.094 20.7187 37.8752 19.875 39.6565 19.875C44.5315 19.6875 47.9065 15 46.5002 10.3125C46.3127 9.6562 45.469 9.4687 45.0002 9.93745L41.6252 13.3125H40.8752L38.5315 10.9687V10.2187L41.9065 6.8437C42.3752 6.37495 42.1877 5.5312 41.5315 5.3437C36.844 3.93745 32.1565 7.4062 31.969 12.1875C31.8752 13.9687 31.1252 15.75 29.8127 17.0625L28.1252 18.6562L23.1565 13.6875L24.0002 12.8437C24.2815 12.5625 24.3752 12.1875 24.1877 11.8125L23.1565 9.6562C23.0627 9.4687 22.969 9.37495 22.7815 9.2812L17.4377 6.2812C17.0627 6.0937 16.6877 6.18745 16.3127 6.4687L14.719 8.06245C14.4377 8.3437 14.344 8.81245 14.5315 9.18745L17.5315 14.5312C17.6252 14.7187 17.719 14.8125 17.9065 14.9062L20.0627 15.9375C20.4377 16.125 20.8127 16.0312 21.094 15.75L21.9377 14.9062L26.9065 19.875L25.219 21.5625C23.9065 22.875 22.1252 23.7187 20.344 23.7187C15.469 23.9062 12.094 28.5937 13.5002 33.2812C13.6877 33.9375 14.5315 34.125 15.0002 33.6562L18.3752 30.2812H19.1252L21.469 32.625V33.375L18.094 36.75C17.6252 37.2187 17.8127 38.0625 18.469 38.25C23.1565 39.6562 27.844 36.1875 28.0315 31.4062C28.1252 29.625 28.8752 27.8437 30.1877 26.5312L31.8752 24.8437L33.2815 26.25C32.344 27.6562 32.344 30.8437 34.5002 32.9062L39.9377 38.3437C41.344 39.75 43.594 39.75 45.0002 38.3437L46.6877 36.6562C48.094 35.25 48.094 33 46.6877 31.5937L41.2502 26.3437ZM20.2502 14.0625L18.9377 13.4062L16.4065 8.9062L17.0627 8.24995L21.5627 10.7812L22.219 12.0937L20.2502 14.0625ZM28.8752 25.3125C27.1877 27 26.2502 29.1562 26.1565 31.4062C26.0627 34.4062 23.6252 36.75 20.6252 36.8437L22.969 34.5C23.1565 34.3125 23.2502 34.125 23.2502 33.8437V32.3437C23.2502 32.0625 23.1565 31.875 22.969 31.6875L20.0627 28.7812C19.8752 28.5937 19.6877 28.5 19.4065 28.5H17.9065C17.6252 28.5 17.4377 28.5937 17.2502 28.7812L15.0002 31.2187C15.0002 28.2187 17.4377 25.7812 20.4377 25.6875C22.6877 25.5937 24.844 24.6562 26.5315 22.9687L31.219 18.2812C32.9065 16.5937 33.844 14.4375 33.9377 12.1875C34.0315 9.18745 36.469 6.8437 39.469 6.74995L37.1252 9.0937C36.9377 9.2812 36.844 9.4687 36.844 9.74995V11.25C36.844 11.5312 36.9377 11.7187 37.1252 11.9062L40.0315 14.8125C40.219 15 40.4065 15.0937 40.6877 15.0937H42.1877C42.469 15.0937 42.6565 15 42.844 14.8125L45.1877 12.4687C45.1877 15.4687 42.844 17.9062 39.7502 18C37.5002 18.0937 35.344 19.0312 33.6565 20.7187L28.8752 25.3125ZM45.469 35.5312L43.7815 37.2187C43.1252 37.875 42.0002 37.875 41.344 37.2187L35.9065 31.7812C32.719 28.5937 36.7502 24.2812 40.1252 27.6562L45.5627 33.0937C46.1252 33.75 46.1252 34.875 45.469 35.5312Z"
                                                        fill="CurrentColor" />
                                                    <path
                                                        d="M38.3438 28.875C37.9688 28.5 37.4062 28.5 37.0312 28.875C36.6563 29.25 36.6563 29.8125 37.0312 30.1875L41.4375 34.5938C41.8125 34.9688 42.375 34.9688 42.75 34.5938C43.125 34.2188 43.125 33.6563 42.75 33.2813L38.3438 28.875Z"
                                                        fill="CurrentColor" />
                                                    <path
                                                        d="M51.75 3.5625L48.4688 0.28125C48.2812 0.09375 48.0938 0 47.8125 0H12.1875C11.9062 0 11.7188 0.09375 11.5313 0.28125L8.25 3.5625C8.0625 3.75 7.96875 4.03125 7.96875 4.21875V39.8438C7.96875 40.125 8.0625 40.3125 8.25 40.5L11.5313 43.7812C11.7188 43.9688 11.9062 44.0625 12.1875 44.0625H25.4062V59.0625C25.4062 59.5312 25.7812 60 26.3438 60C26.9062 60 27.2812 59.625 27.2812 59.0625V44.0625H32.8125V59.0625C32.8125 59.5312 33.1875 60 33.75 60C34.3125 60 34.6875 59.625 34.6875 59.0625V44.0625H47.8125C48.0938 44.0625 48.2812 43.9688 48.4688 43.7812L51.75 40.5C51.9375 40.3125 52.0312 40.125 52.0312 39.8438V4.21875C52.0312 4.03125 51.9375 3.75 51.75 3.5625ZM50.25 39.4688L47.5312 42.1875H12.5625L9.84375 39.4688V4.59375L12.5625 1.875H47.4375L50.1562 4.59375V39.4688H50.25Z"
                                                        fill="CurrentColor" />
                                                </svg>
                                            </div>
                                            <div class="content">
                                                <h3><a href="#">Expert Service</a></h3>
                                                <p>Expert technicians will keep your vehicle in top running condition.
                                                </p>
                                                <div class="meta style">
                                                    <a href="#" class="btn-button">
                                                        <span>Schedule Service</span>
                                                        <i class="icon-autodeal-next"></i>
                                                    </a>
                                                </div>

                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination3"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- widegt categori -->
            <section class="tf-section3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section flex align-center justify-space flex-wrap gap-20 wow fadeInUpSmall"
                                data-wow-delay="0.2s" data-wow-duration="1000ms">
                                <h2>Popular Brands</h2>
                            </div>
                        </div>
                        <div class="col-lg-12 ">
                            <div dir="ltr" class="swiper partner-slide overflow-hidden">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner1.png"
                                                    src="assets/images/partner/partner1.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner2.png"
                                                    src="assets/images/partner/partner2.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Kia</div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner3.png"
                                                    src="assets/images/partner/partner3.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner4.png"
                                                    src="assets/images/partner/partner4.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner5.png"
                                                    src="assets/images/partner/partner5.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner6.png"
                                                    src="assets/images/partner/partner6.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner1.png"
                                                    src="assets/images/partner/partner1.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner2.png"
                                                    src="assets/images/partner/partner2.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Kia</div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner3.png"
                                                    src="assets/images/partner/partner3.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner4.png"
                                                    src="assets/images/partner/partner4.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner5.png"
                                                    src="assets/images/partner/partner5.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#" class="partner-item style-1">
                                            <div class="image">
                                                <img class="lazyload" data-src="assets/images/partner/partner6.png"
                                                    src="assets/images/partner/partner6.png" alt="images">
                                            </div>
                                            <div class="content center">
                                                <div class="fs-16 fw-6 title text-color-2 font-2">Land Rover </div>
                                                <span class="sub-title fs-12 fw-4 font-2">271 Car</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- widegt List car -->
            <section class="tf-section3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section flex align-center justify-space flex-wrap gap-20">
                                <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">Used Cars
                                    by Budget</h2>
                                <a href="listing-grid2.html" class="tf-btn-arrow wow fadeInUpSmall"
                                    data-wow-delay="0.2s" data-wow-duration="1000ms">View all<i
                                        class="icon-autodeal-btn-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="flat-tabs themesflat-tabs">
                                <div class="box-tab center">
                                    <ul class="menu-tab tab-title style flex ">
                                        <li class="item-title active ">
                                            <h5 class="inner">Auto Decar used cars</h5>
                                        </li>
                                        <li class="item-title">
                                            <h5 class="inner">$20.000 - $50.000</h5>
                                        </li>
                                        <li class="item-title">
                                            <h5 class="inner">$50.000 - $70.000</h5>
                                        </li>
                                        <li class="item-title">
                                            <h5 class="inner">$70.000 - $90.000</h5>
                                        </li>
                                        <li class="item-title">
                                            <h5 class="inner">$90.000 - $120.000</h5>
                                        </li>

                                    </ul>
                                </div>
                                <div class="content-tab">
                                    <div class="content-inner tab-content">
                                        <div class="list-car-grid-2">
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car28.jpg"
                                                            src="assets/images/car-list/car28.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload"
                                                                data-src="assets/images/author/avt-cm1.jpg"
                                                                src="assets/images/author/avt-cm1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car29.jpg"
                                                            src="assets/images/car-list/car29.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/1.jpg"
                                                                src="assets/images/author/1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car25.jpg"
                                                            src="assets/images/car-list/car25.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/3.png"
                                                                src="assets/images/author/3.png" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car27.jpg"
                                                            src="assets/images/car-list/car27.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/5.jpg"
                                                                src="assets/images/author/5.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-inner tab-content">
                                        <div class="list-car-grid-2">
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car28.jpg"
                                                            src="assets/images/car-list/car28.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload"
                                                                data-src="assets/images/author/avt-cm1.jpg"
                                                                src="assets/images/author/avt-cm1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car29.jpg"
                                                            src="assets/images/car-list/car29.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/1.jpg"
                                                                src="assets/images/author/1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car25.jpg"
                                                            src="assets/images/car-list/car25.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/3.png"
                                                                src="assets/images/author/3.png" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car27.jpg"
                                                            src="assets/images/car-list/car27.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/5.jpg"
                                                                src="assets/images/author/5.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-inner tab-content">
                                        <div class="list-car-grid-2">
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car28.jpg"
                                                            src="assets/images/car-list/car28.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload"
                                                                data-src="assets/images/author/avt-cm1.jpg"
                                                                src="assets/images/author/avt-cm1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car29.jpg"
                                                            src="assets/images/car-list/car29.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/1.jpg"
                                                                src="assets/images/author/1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car25.jpg"
                                                            src="assets/images/car-list/car25.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/3.png"
                                                                src="assets/images/author/3.png" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car27.jpg"
                                                            src="assets/images/car-list/car27.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/5.jpg"
                                                                src="assets/images/author/5.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-inner tab-content">
                                        <div class="list-car-grid-2">
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car28.jpg"
                                                            src="assets/images/car-list/car28.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload"
                                                                data-src="assets/images/author/avt-cm1.jpg"
                                                                src="assets/images/author/avt-cm1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car29.jpg"
                                                            src="assets/images/car-list/car29.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/1.jpg"
                                                                src="assets/images/author/1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car25.jpg"
                                                            src="assets/images/car-list/car25.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/3.png"
                                                                src="assets/images/author/3.png" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car27.jpg"
                                                            src="assets/images/car-list/car27.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/5.jpg"
                                                                src="assets/images/author/5.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-inner tab-content">
                                        <div class="list-car-grid-2">
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car28.jpg"
                                                            src="assets/images/car-list/car28.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload"
                                                                data-src="assets/images/author/avt-cm1.jpg"
                                                                src="assets/images/author/avt-cm1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car29.jpg"
                                                            src="assets/images/car-list/car29.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/1.jpg"
                                                                src="assets/images/author/1.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car25.jpg"
                                                            src="assets/images/car-list/car25.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/3.png"
                                                                src="assets/images/author/3.png" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-car-list style-2 style-dark hv-one">
                                                <div class="image-group relative ">
                                                    <div class="top flex-two">
                                                        <ul class="d-flex gap-8">
                                                            <li class="flag-tag success">Featured</li>
                                                            <li class="flag-tag style-1">
                                                                <div class="icon">
                                                                    <svg width="16" height="13" viewBox="0 0 16 13"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M1.5 9L4.93933 5.56067C5.07862 5.42138 5.24398 5.31089 5.42597 5.2355C5.60796 5.16012 5.80302 5.12132 6 5.12132C6.19698 5.12132 6.39204 5.16012 6.57403 5.2355C6.75602 5.31089 6.92138 5.42138 7.06067 5.56067L10.5 9M9.5 8L10.4393 7.06067C10.5786 6.92138 10.744 6.81089 10.926 6.7355C11.108 6.66012 11.303 6.62132 11.5 6.62132C11.697 6.62132 11.892 6.66012 12.074 6.7355C12.256 6.81089 12.4214 6.92138 12.5607 7.06067L14.5 9M2.5 11.5H13.5C13.7652 11.5 14.0196 11.3946 14.2071 11.2071C14.3946 11.0196 14.5 10.7652 14.5 10.5V2.5C14.5 2.23478 14.3946 1.98043 14.2071 1.79289C14.0196 1.60536 13.7652 1.5 13.5 1.5H2.5C2.23478 1.5 1.98043 1.60536 1.79289 1.79289C1.60536 1.98043 1.5 2.23478 1.5 2.5V10.5C1.5 10.7652 1.60536 11.0196 1.79289 11.2071C1.98043 11.3946 2.23478 11.5 2.5 11.5ZM9.5 4H9.50533V4.00533H9.5V4ZM9.75 4C9.75 4.0663 9.72366 4.12989 9.67678 4.17678C9.62989 4.22366 9.5663 4.25 9.5 4.25C9.4337 4.25 9.37011 4.22366 9.32322 4.17678C9.27634 4.12989 9.25 4.0663 9.25 4C9.25 3.9337 9.27634 3.87011 9.32322 3.82322C9.37011 3.77634 9.4337 3.75 9.5 3.75C9.5663 3.75 9.62989 3.77634 9.67678 3.82322C9.72366 3.87011 9.75 3.9337 9.75 4Z"
                                                                            stroke="white" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                                6
                                                            </li>
                                                        </ul>
                                                        <div class="year flag-tag">2024</div>
                                                    </div>
                                                    <ul class="change-heart flex">
                                                        <li class="box-icon w-32">
                                                            <a data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasBottom"
                                                                aria-controls="offcanvasBottom" class="icon">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5.25 16.5L1.5 12.75M1.5 12.75L5.25 9M1.5 12.75H12.75M12.75 1.5L16.5 5.25M16.5 5.25L12.75 9M16.5 5.25H5.25"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="box-icon w-32">
                                                            <a href="my-favorite.html" class="icon">
                                                                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M16.5 4.875C16.5 2.80417 14.7508 1.125 12.5933 1.125C10.9808 1.125 9.59583 2.06333 9 3.4025C8.40417 2.06333 7.01917 1.125 5.40583 1.125C3.25 1.125 1.5 2.80417 1.5 4.875C1.5 10.8917 9 14.875 9 14.875C9 14.875 16.5 10.8917 16.5 4.875Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="img-style">
                                                        <img class="lazyload"
                                                            data-src="assets/images/car-list/car27.jpg"
                                                            src="assets/images/car-list/car27.jpg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="text-address">
                                                        <p class="text-color-3 font">Sedan</p>
                                                    </div>
                                                    <h5 class="link-style-1">
                                                        <a href="listing-detail-v3.html">2017 BMV X1 xDrive 20d
                                                            xline</a>
                                                    </h5>
                                                    <div class="icon-box flex flex-wrap">
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-km1"></i>
                                                            <span>72,491 kms</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-diesel"></i>
                                                            <span>Diesel</span>
                                                        </div>
                                                        <div class="icons flex-three">
                                                            <i class="icon-autodeal-automatic"></i>
                                                            <span>Automatic</span>
                                                        </div>
                                                    </div>
                                                    <div class="money fs-20 fw-5 lh-25 text-color-3">$73,000</div>
                                                    <div class="days-box flex justify-space align-center">
                                                        <div class="img-author">
                                                            <img class="lazyload" data-src="assets/images/author/5.jpg"
                                                                src="assets/images/author/5.jpg" alt="image">
                                                            <span class="font text-color-2 fw-5">Kathryn Murphy</span>
                                                        </div>
                                                        <a href="listing-detail-v3.html" class="view-car">View car</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- widegt tetimonial -->
            <section class="tf-section bg-1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section center">
                                <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">We love
                                    our clients</h2>
                                <p class="mt-18 wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                                    Discover exceptional experiences through testimonials from our satisfied customers.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div dir="ltr" class="swiper-container carousel-7 overflow-hidden">
                                <div class="swiper-wrapper ">
                                    <div class="swiper-slide">
                                        <div class="tf-testimonial style-2 box-tes">
                                            <p class="fs-16 lh-22 text-color-2">"My experience with property management
                                                services has exceeded expectations. They efficiently manage properties
                                                with a professional and attentive approach in every situation. I feel
                                                reassured that any issue will be resolved promptly and effectively."</p>
                                            <div class="author-box flex">
                                                <div class="images">
                                                    <img class=" ls-is-cached lazyloaded"
                                                        data-src="assets/images/author/avt-cm1.jpg"
                                                        src="assets/images/author/avt-cm1.jpg" alt="images">
                                                </div>
                                                <div class="content">
                                                    <h5>Arlene McCoy</h5>
                                                    <p class="fs-12 lh-16">CEO Themesflat</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="tf-testimonial style-2 box-tes">
                                            <p class="fs-16 lh-22 text-color-2">"My experience with property management
                                                services has exceeded expectations. They efficiently manage properties
                                                with a professional and attentive approach in every situation. I feel
                                                reassured that any issue will be resolved promptly and effectively."</p>
                                            <div class="author-box flex">
                                                <div class="images">
                                                    <img class=" ls-is-cached lazyloaded"
                                                        data-src="assets/images/author/avt-cm3.jpg"
                                                        src="assets/images/author/avt-cm3.jpg" alt="images">
                                                </div>
                                                <div class="content">
                                                    <h5>Arlene McCoy</h5>
                                                    <p class="fs-12 lh-16">CEO Themesflat</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="tf-testimonial style-2 box-tes">
                                            <p class="fs-16 lh-22 text-color-2">"My experience with property management
                                                services has exceeded expectations. They efficiently manage properties
                                                with a professional and attentive approach in every situation. I feel
                                                reassured that any issue will be resolved promptly and effectively."</p>
                                            <div class="author-box flex">
                                                <div class="images">
                                                    <img class=" ls-is-cached lazyloaded"
                                                        data-src="assets/images/author/avt2.jpg"
                                                        src="assets/images/author/avt2.jpg" alt="images">
                                                </div>
                                                <div class="content">
                                                    <h5>Arlene McCoy</h5>
                                                    <p class="fs-12 lh-16">CEO Themesflat</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-pagination3"></div>
                            </div>
                        </div>

                    </div>

                </div>
            </section>

            <!-- widegt blog -->
            <section class="section-blog tf-section">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-section flex align-center justify-space flex-wrap gap-20">
                                <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">News to
                                    help choose your car</h2>
                                <a href="blog-grid.html" class="tf-btn-arrow wow fadeInUpSmall" data-wow-delay="0.2s"
                                    data-wow-duration="1000ms">View all<i class="icon-autodeal-btn-right"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="blog-article-left">
                                <div class="blog-article-item hover-img ">
                                    <div class="images img-style relative flex-none">
                                        <img class=" ls-is-cached lazyloaded" data-src="assets/images/blog/blog-19.jpg"
                                            src="assets/images/blog/blog-19.jpg" alt="images">
                                        <div class="date">January 28, 2024</div>
                                    </div>
                                    <div class="content">
                                        <div class="sub-box flex align-center fs-13 fw-6">
                                            <a href="#" class="admin fw-7 text-color-2">Jerome Bell</a>
                                            <a href="#" class="category text-color-3">First Drives</a>
                                        </div>
                                        <h3><a href="blog-detail.html">Get Ready For A Diesel Mild-Hybrid Toyota
                                                Fortuner In...</a></h3>
                                        <p>The sub-4 metre SUV segment has been quite active over the last six
                                            months or so, with the launch of various facelifted...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="blog-article-right">
                                <div class="blog-article-item style3 hover-img wow fadeInUpSmall" data-wow-delay="0.2s"
                                    data-wow-duration="1000ms">
                                    <div class="images img-style relative flex-none">
                                        <img class=" ls-is-cached lazyloaded" data-src="assets/images/blog/blog-20.jpg"
                                            src="assets/images/blog/blog-20.jpg" alt="images">
                                    </div>
                                    <div class="content">
                                        <div class="sub-box flex align-center flex-wrap fs-13 fw-6">
                                            <a href="#" class="admin fw-7 text-color-2">Jerome Bell</a>
                                            <a href="#" class="category text-color-3 fw-4">First Drives</a>
                                            <a href="#" class="date fw-4 fs-12 font-2">February 16, 2024</a>
                                        </div>
                                        <h3><a href="blog-detail.html">This Tiny EV Is 14 Seconds Faster on Track than
                                                an AMG</a></h3>
                                        <p>The sub-4 metre SUV segment has been quite active over the last six
                                            months or so, with the launch of various facelifted...</p>
                                    </div>
                                </div>
                                <div class="blog-article-item style3 hover-img wow fadeInUpSmall" data-wow-delay="0.25s"
                                    data-wow-duration="1000ms">
                                    <div class="images img-style relative flex-none">
                                        <img class=" ls-is-cached lazyloaded" data-src="assets/images/blog/blog-21.jpg"
                                            src="assets/images/blog/blog-21.jpg" alt="images">
                                    </div>
                                    <div class="content">
                                        <div class="sub-box flex align-center flex-wrap fs-13 fw-6">
                                            <a href="#" class="admin fw-7 text-color-2">Jerome Bell</a>
                                            <a href="#" class="category text-color-3">First Drives</a>
                                            <a href="#" class="date fw-4 fs-12 font-2">February 16, 2024</a>
                                        </div>
                                        <h3><a href="blog-detail.html">The electric ferrari could cost over half a
                                                million dollars</a></h3>
                                        <p>The sub-4 metre SUV segment has been quite active over the last six
                                            months or so, with the launch of various facelifted...</p>
                                    </div>
                                </div>
                                <div class="blog-article-item style3 hover-img wow fadeInUpSmall" data-wow-delay="0.3s"
                                    data-wow-duration="1000ms">
                                    <div class="images img-style relative flex-none">
                                        <img class=" ls-is-cached lazyloaded" data-src="assets/images/blog/blog-22.jpg"
                                            src="assets/images/blog/blog-22.jpg" alt="images">
                                    </div>
                                    <div class="content">
                                        <div class="sub-box flex align-center flex-wrap fs-13 fw-6">
                                            <a href="#" class="admin fw-7 text-color-2">Jerome Bell</a>
                                            <a href="#" class="category text-color-3">First Drives</a>
                                            <a href="#" class="date fw-4 fs-12 font-2">February 16, 2024</a>
                                        </div>
                                        <h3><a href="blog-detail.html">Cadillac uncovers gorgeous coupe it should've
                                                built</a></h3>
                                        <p>The sub-4 metre SUV segment has been quite active over the last six
                                            months or so, with the launch of various facelifted...</p>
                                    </div>
                                </div>
                                <div class="flat-bt-top wow fadeInUpSmall" data-wow-delay="0.4s"
                                    data-wow-duration="1000ms">
                                    <a class="sc-button btn-1" href="#">
                                        <span>View all news</span>
                                        <i class="icon-autodeal-next"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- logo -->
            <section class="flat-brand tf-section3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title-section center wow fadeInUpSmall" data-wow-delay="0.2s"
                                data-wow-duration="1000ms">
                                <h2>Our partners</h2>
                            </div>
                            <div dir="ltr" class="swiper-container carousel-5">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="slogan-logo">
                                            <a href="#">
                                                <img class="lazyload" data-src="assets/images/partner/par1.png"
                                                    src="assets/images/partner/par1.png" alt="images">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="slogan-logo">
                                            <a href="#">
                                                <img class="lazyload" data-src="assets/images/partner/par2.png"
                                                    src="assets/images/partner/par2.png" alt="images">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="slogan-logo">
                                            <a href="#">
                                                <img class="lazyload" data-src="assets/images/partner/par3.png"
                                                    src="assets/images/partner/par3.png" alt="images">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="slogan-logo">
                                            <a href="#">
                                                <img class="lazyload" data-src="assets/images/partner/par4.png"
                                                    src="assets/images/partner/par4.png" alt="images">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="slogan-logo">
                                            <a href="#">
                                                <img class="lazyload" data-src="assets/images/partner/par5.png"
                                                    src="assets/images/partner/par5.png" alt="images">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="slogan-logo">
                                            <a href="#">
                                                <img class="lazyload" data-src="assets/images/partner/par6.png"
                                                    src="assets/images/partner/par6.png" alt="images">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            @include('site.partials.footer')

            <!-- Bottom -->
        </div>
        <!-- /#page -->

    </div>

    <!-- Modal Popup Bid -->

    <div class="modal fade popup login-form" id="popup_bid" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body space-y-20 pd-40">
                    <div class="wrap-modal flex">
                        <div class="images flex-none">
                            <img src="assets/images/section/login.jpg" alt="images">
                        </div>
                        <div class="content">
                            <h1 class="title-login">Login</h1>
                            <div class="comments">
                                <div class="respond-comment">
                                    <form method="post" class="comment-form form-submit" action="#"
                                        accept-charset="utf-8">
                                        <fieldset class="">
                                            <label class="fw-6">Account</label>
                                            <input type="text" id="text" class="tb-my-input" name="text"
                                                placeholder="Your name">
                                            <div class="icon">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M11.8127 4.5C11.8127 5.24592 11.5164 5.96129 10.989 6.48874C10.4615 7.01618 9.74615 7.3125 9.00023 7.3125C8.25431 7.3125 7.53893 7.01618 7.01149 6.48874C6.48404 5.96129 6.18773 5.24592 6.18773 4.5C6.18773 3.75408 6.48404 3.03871 7.01149 2.51126C7.53893 1.98382 8.25431 1.6875 9.00023 1.6875C9.74615 1.6875 10.4615 1.98382 10.989 2.51126C11.5164 3.03871 11.8127 3.75408 11.8127 4.5ZM3.37598 15.0885C3.40008 13.6128 4.00323 12.2056 5.05536 11.1705C6.10749 10.1354 7.52429 9.55535 9.00023 9.55535C10.4762 9.55535 11.893 10.1354 12.9451 11.1705C13.9972 12.2056 14.6004 13.6128 14.6245 15.0885C12.86 15.8976 10.9413 16.3151 9.00023 16.3125C6.99323 16.3125 5.08823 15.8745 3.37598 15.0885Z"
                                                        stroke="#B6B6B6" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                        </fieldset>
                                        <fieldset class="style-wrap">
                                            <label class="fw-6">Password</label>
                                            <input type="password" class="input-form password-input"
                                                placeholder="Your password">
                                            <div class="icon">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.375 7.875V5.0625C12.375 4.16739 12.0194 3.30895 11.3865 2.67601C10.7535 2.04308 9.89511 1.6875 9 1.6875C8.10489 1.6875 7.24645 2.04308 6.61351 2.67601C5.98058 3.30895 5.625 4.16739 5.625 5.0625V7.875M5.0625 16.3125H12.9375C13.3851 16.3125 13.8143 16.1347 14.1307 15.8182C14.4472 15.5018 14.625 15.0726 14.625 14.625V9.5625C14.625 9.11495 14.4472 8.68573 14.1307 8.36926C13.8143 8.05279 13.3851 7.875 12.9375 7.875H5.0625C4.61495 7.875 4.18573 8.05279 3.86926 8.36926C3.55279 8.68573 3.375 9.11495 3.375 9.5625V14.625C3.375 15.0726 3.55279 15.5018 3.86926 15.8182C4.18573 16.1347 4.61495 16.3125 5.0625 16.3125Z"
                                                        stroke="#B6B6B6" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                        </fieldset>
                                        <div class="title-forgot"><a class="fs-14 fw-4">Forgot password</a> </div>
                                        <button class="sc-button" name="submit" type="submit">
                                            <span>Login</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-box text-center fs-14">Don’t you have an account? <a
                                    class="font-2 fw-7 fs-14 color-popup text-color-3" data-toggle="modal"
                                    data-target="#popup_bid2" data-dismiss="modal" aria-label="Close">Register</a></div>
                            <p class="texts line fs-12 text-center">or login with</p>
                            <div class="button-box flex">
                                <a href="#" class="flex align-center">
                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.43242 12.5863L3.73625 15.1852L1.19176 15.239C0.431328 13.8286 0 12.2149 0 10.5C0 8.84179 0.403281 7.27804 1.11812 5.90112H1.11867L3.38398 6.31644L4.37633 8.56815C4.16863 9.17366 4.05543 9.82366 4.05543 10.5C4.05551 11.2341 4.18848 11.9374 4.43242 12.5863Z"
                                            fill="#FBBB00" />
                                        <path
                                            d="M19.8242 8.6319C19.939 9.23682 19.9989 9.86155 19.9989 10.5C19.9989 11.216 19.9236 11.9143 19.7802 12.588C19.2934 14.8803 18.0214 16.8819 16.2594 18.2984L16.2588 18.2978L13.4055 18.1522L13.0017 15.6314C14.1709 14.9456 15.0847 13.8726 15.566 12.588H10.2188V8.6319H19.8242Z"
                                            fill="#518EF8" />
                                        <path
                                            d="M16.2595 18.2978L16.2601 18.2984C14.5464 19.6758 12.3694 20.5 9.99965 20.5C6.19141 20.5 2.88043 18.3715 1.19141 15.239L4.43207 12.5863C5.27656 14.8401 7.45074 16.4445 9.99965 16.4445C11.0952 16.4445 12.1216 16.1484 13.0024 15.6313L16.2595 18.2978Z"
                                            fill="#28B446" />
                                        <path
                                            d="M16.382 2.80219L13.1425 5.45437C12.2309 4.88461 11.1534 4.55547 9.99906 4.55547C7.39246 4.55547 5.17762 6.23348 4.37543 8.56812L1.11773 5.90109H1.11719C2.78148 2.6923 6.13422 0.5 9.99906 0.5C12.4254 0.5 14.6502 1.3643 16.382 2.80219Z"
                                            fill="#F14336" />
                                    </svg>
                                    <span class="fw-6">Google</span>
                                </a>
                                <a href="#" class="flex align-center">
                                    <svg width="21" height="21" viewBox="0 0 21 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.5 10.5C20.5 15.4914 16.843 19.6285 12.0625 20.3785V13.3906H14.3926L14.8359 10.5H12.0625V8.62422C12.0625 7.8332 12.45 7.0625 13.6922 7.0625H14.9531V4.60156C14.9531 4.60156 13.8086 4.40625 12.7145 4.40625C10.4305 4.40625 8.9375 5.79063 8.9375 8.29688V10.5H6.39844V13.3906H8.9375V20.3785C4.15703 19.6285 0.5 15.4914 0.5 10.5C0.5 4.97734 4.97734 0.5 10.5 0.5C16.0227 0.5 20.5 4.97734 20.5 10.5Z"
                                            fill="#1877F2" />
                                        <path
                                            d="M14.3926 13.3906L14.8359 10.5H12.0625V8.62418C12.0625 7.83336 12.4499 7.0625 13.6921 7.0625H14.9531V4.60156C14.9531 4.60156 13.8088 4.40625 12.7146 4.40625C10.4304 4.40625 8.9375 5.79063 8.9375 8.29688V10.5H6.39844V13.3906H8.9375V20.3785C9.44664 20.4584 9.96844 20.5 10.5 20.5C11.0316 20.5 11.5534 20.4584 12.0625 20.3785V13.3906H14.3926Z"
                                            fill="white" />
                                    </svg>
                                    <span class="fw-6">Facebook</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade popup login-form" id="popup_bid2" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content ">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body space-y-20 pd-40 style2">
                    <div class="wrap-modal flex">
                        <div class="images flex-none relative">
                            <img src="assets/images/section/register.jpg" alt="images">
                        </div>
                        <div class="content">
                            <h1 class="title-login">Register</h1>
                            <div class="comments">
                                <div class="respond-comment">
                                    <form method="post" class="comment-form form-submit" action="#"
                                        accept-charset="utf-8" novalidate="novalidate">

                                        <fieldset class="">
                                            <label class="fw-6">User name</label>
                                            <input type="text" class="tb-my-input" name="text" placeholder="User name">
                                            <div class="icon">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M11.8127 4.5C11.8127 5.24592 11.5164 5.96129 10.989 6.48874C10.4615 7.01618 9.74615 7.3125 9.00023 7.3125C8.25431 7.3125 7.53893 7.01618 7.01149 6.48874C6.48404 5.96129 6.18773 5.24592 6.18773 4.5C6.18773 3.75408 6.48404 3.03871 7.01149 2.51126C7.53893 1.98382 8.25431 1.6875 9.00023 1.6875C9.74615 1.6875 10.4615 1.98382 10.989 2.51126C11.5164 3.03871 11.8127 3.75408 11.8127 4.5ZM3.37598 15.0885C3.40008 13.6128 4.00323 12.2056 5.05536 11.1705C6.10749 10.1354 7.52429 9.55535 9.00023 9.55535C10.4762 9.55535 11.893 10.1354 12.9451 11.1705C13.9972 12.2056 14.6004 13.6128 14.6245 15.0885C12.86 15.8976 10.9413 16.3151 9.00023 16.3125C6.99323 16.3125 5.08823 15.8745 3.37598 15.0885Z"
                                                        stroke="#B6B6B6" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                        </fieldset>
                                        <fieldset class="t">
                                            <label class="fw-6">Email address</label>
                                            <input type="email" class="tb-my-input" name="email"
                                                placeholder="Email address">
                                            <div class="icon">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M11.8127 4.5C11.8127 5.24592 11.5164 5.96129 10.989 6.48874C10.4615 7.01618 9.74615 7.3125 9.00023 7.3125C8.25431 7.3125 7.53893 7.01618 7.01149 6.48874C6.48404 5.96129 6.18773 5.24592 6.18773 4.5C6.18773 3.75408 6.48404 3.03871 7.01149 2.51126C7.53893 1.98382 8.25431 1.6875 9.00023 1.6875C9.74615 1.6875 10.4615 1.98382 10.989 2.51126C11.5164 3.03871 11.8127 3.75408 11.8127 4.5ZM3.37598 15.0885C3.40008 13.6128 4.00323 12.2056 5.05536 11.1705C6.10749 10.1354 7.52429 9.55535 9.00023 9.55535C10.4762 9.55535 11.893 10.1354 12.9451 11.1705C13.9972 12.2056 14.6004 13.6128 14.6245 15.0885C12.86 15.8976 10.9413 16.3151 9.00023 16.3125C6.99323 16.3125 5.08823 15.8745 3.37598 15.0885Z"
                                                        stroke="#B6B6B6" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>

                                        </fieldset>
                                        <fieldset class="">
                                            <label class="fw-6">Password</label>
                                            <input id="password-field" type="password" class="input-form password-input"
                                                placeholder="Your password">
                                            <div toggle="#password-field"
                                                class="fa fa-fw fa-eye field-icon toggle-password"></div>
                                            <div class="icon">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.375 7.875V5.0625C12.375 4.16739 12.0194 3.30895 11.3865 2.67601C10.7535 2.04308 9.89511 1.6875 9 1.6875C8.10489 1.6875 7.24645 2.04308 6.61351 2.67601C5.98058 3.30895 5.625 4.16739 5.625 5.0625V7.875M5.0625 16.3125H12.9375C13.3851 16.3125 13.8143 16.1347 14.1307 15.8182C14.4472 15.5018 14.625 15.0726 14.625 14.625V9.5625C14.625 9.11495 14.4472 8.68573 14.1307 8.36926C13.8143 8.05279 13.3851 7.875 12.9375 7.875H5.0625C4.61495 7.875 4.18573 8.05279 3.86926 8.36926C3.55279 8.68573 3.375 9.11495 3.375 9.5625V14.625C3.375 15.0726 3.55279 15.5018 3.86926 15.8182C4.18573 16.1347 4.61495 16.3125 5.0625 16.3125Z"
                                                        stroke="#B6B6B6" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>

                                        </fieldset>
                                        <fieldset class="">
                                            <label class="fw-6">Confirm password</label>
                                            <input id="password-field1" type="password"
                                                class="input-form password-input" placeholder="Confirm password">
                                            <div toggle="#password-field1"
                                                class="fa fa-fw fa-eye field-icon toggle-password"></div>
                                            <div class="icon">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.375 7.875V5.0625C12.375 4.16739 12.0194 3.30895 11.3865 2.67601C10.7535 2.04308 9.89511 1.6875 9 1.6875C8.10489 1.6875 7.24645 2.04308 6.61351 2.67601C5.98058 3.30895 5.625 4.16739 5.625 5.0625V7.875M5.0625 16.3125H12.9375C13.3851 16.3125 13.8143 16.1347 14.1307 15.8182C14.4472 15.5018 14.625 15.0726 14.625 14.625V9.5625C14.625 9.11495 14.4472 8.68573 14.1307 8.36926C13.8143 8.05279 13.3851 7.875 12.9375 7.875H5.0625C4.61495 7.875 4.18573 8.05279 3.86926 8.36926C3.55279 8.68573 3.375 9.11495 3.375 9.5625V14.625C3.375 15.0726 3.55279 15.5018 3.86926 15.8182C4.18573 16.1347 4.61495 16.3125 5.0625 16.3125Z"
                                                        stroke="#B6B6B6" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>

                                        </fieldset>
                                        <button class="sc-button" name="submit" type="submit">
                                            <span>Sign Up</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-box text-center fs-14">Don’t you have an account?<a
                                    class="font-2 fw-7 fs-14 color-popup text-color-3" data-toggle="modal"
                                    data-target="#popup_bid" data-dismiss="modal" aria-label="Close">Login</a></div>
                            <p class="texts line fs-12 text-center">or Register with</p>
                            <div class="button-box flex">
                                <a href="#" class="flex align-center">
                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.43242 12.5863L3.73625 15.1852L1.19176 15.239C0.431328 13.8286 0 12.2149 0 10.5C0 8.84179 0.403281 7.27804 1.11812 5.90112H1.11867L3.38398 6.31644L4.37633 8.56815C4.16863 9.17366 4.05543 9.82366 4.05543 10.5C4.05551 11.2341 4.18848 11.9374 4.43242 12.5863Z"
                                            fill="#FBBB00" />
                                        <path
                                            d="M19.8242 8.6319C19.939 9.23682 19.9989 9.86155 19.9989 10.5C19.9989 11.216 19.9236 11.9143 19.7802 12.588C19.2934 14.8803 18.0214 16.8819 16.2594 18.2984L16.2588 18.2978L13.4055 18.1522L13.0017 15.6314C14.1709 14.9456 15.0847 13.8726 15.566 12.588H10.2188V8.6319H19.8242Z"
                                            fill="#518EF8" />
                                        <path
                                            d="M16.2595 18.2978L16.2601 18.2984C14.5464 19.6758 12.3694 20.5 9.99965 20.5C6.19141 20.5 2.88043 18.3715 1.19141 15.239L4.43207 12.5863C5.27656 14.8401 7.45074 16.4445 9.99965 16.4445C11.0952 16.4445 12.1216 16.1484 13.0024 15.6313L16.2595 18.2978Z"
                                            fill="#28B446" />
                                        <path
                                            d="M16.382 2.80219L13.1425 5.45437C12.2309 4.88461 11.1534 4.55547 9.99906 4.55547C7.39246 4.55547 5.17762 6.23348 4.37543 8.56812L1.11773 5.90109H1.11719C2.78148 2.6923 6.13422 0.5 9.99906 0.5C12.4254 0.5 14.6502 1.3643 16.382 2.80219Z"
                                            fill="#F14336" />
                                    </svg>
                                    <span class="fw-6">Google</span>
                                </a>
                                <a href="#" class="flex align-center">
                                    <svg width="21" height="21" viewBox="0 0 21 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.5 10.5C20.5 15.4914 16.843 19.6285 12.0625 20.3785V13.3906H14.3926L14.8359 10.5H12.0625V8.62422C12.0625 7.8332 12.45 7.0625 13.6922 7.0625H14.9531V4.60156C14.9531 4.60156 13.8086 4.40625 12.7145 4.40625C10.4305 4.40625 8.9375 5.79063 8.9375 8.29688V10.5H6.39844V13.3906H8.9375V20.3785C4.15703 19.6285 0.5 15.4914 0.5 10.5C0.5 4.97734 4.97734 0.5 10.5 0.5C16.0227 0.5 20.5 4.97734 20.5 10.5Z"
                                            fill="#1877F2" />
                                        <path
                                            d="M14.3926 13.3906L14.8359 10.5H12.0625V8.62418C12.0625 7.83336 12.4499 7.0625 13.6921 7.0625H14.9531V4.60156C14.9531 4.60156 13.8088 4.40625 12.7146 4.40625C10.4304 4.40625 8.9375 5.79063 8.9375 8.29688V10.5H6.39844V13.3906H8.9375V20.3785C9.44664 20.4584 9.96844 20.5 10.5 20.5C11.0316 20.5 11.5534 20.4584 12.0625 20.3785V13.3906H14.3926Z"
                                            fill="white" />
                                    </svg>
                                    <span class="fw-6">Facebook</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom" >
        <div class="offcanvas-header">
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body small">
            <div id="compare_listing_wrap">
                <div id="tfcl-compare-listings" class="compare-listing listing-open">
                    <div id="tfcl-compare-listing-listings">
                        <div class="compare-listing-body">
                            <div class="compare-thumb-main">
                                <div class="compare-thumb tfcl-compare-listing" data-listing-id="267">
                                    <button type="button" class="compare-listing-remove">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="19"
                                            viewBox="0 0 18 19" fill="none">
                                            <path d="M4.5 14L13.5 5M4.5 5L13.5 14" stroke="#24272C" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                    <img loading="lazy" class="compare-listing-img" alt="image"
                                        src="assets/images/dashboard/compare1.jpg">
                                    <div class="content">
                                        <h3 class="tfcl-listing-title title">
                                            <a title="Leslie Alexander"
                                                href="../../../autodealwp.themesflat.co/listing/dongfeng-aeolus-yixuan-mach/index.html">2017
                                                BMV X1 xDrive 20d xline</a>
                                        </h3>
                                        <ul class="description">
                                            <li class="mileage"><i class="icon-autodeal-km1"></i> 72,491 kms</li>
                                            <li class="fuel"><i class="icon-autodeal-diesel"></i> Diesel</li>
                                            <li class="trans"><i class="icon-autodeal-automatic"></i> Automatic</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="compare-thumb tfcl-compare-listing" data-listing-id="266">
                                    <button type="button" class="compare-listing-remove">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="19"
                                            viewBox="0 0 18 19" fill="none">
                                            <path d="M4.5 14L13.5 5M4.5 5L13.5 14" stroke="#24272C" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                    <img loading="lazy" class="compare-listing-img" alt="image"
                                        src="assets/images/dashboard/compare2.jpg">
                                    <div class="content">
                                        <h3 class="tfcl-listing-title title">
                                            <a title="Leslie Alexander"
                                                href="../../../autodealwp.themesflat.co/listing/toyota-camry-2025/index.html">2017
                                                BMV X1
                                                xDrive 20d xline</a>
                                        </h3>
                                        <ul class="description">
                                            <li class="mileage"><i class="icon-autodeal-km1"></i> 72,491 kms</li>
                                            <li class="fuel"><i class="icon-autodeal-diesel"></i> Hybrid</li>
                                            <li class="trans"><i class="icon-autodeal-automatic"></i> Automatic</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <a href="compare.html" class="button tfcl-compare-listing-button">Compare</a>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>


    <!-- go top button -->
    <div class="progress-wrap active-progress">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 286.138;">
            </path>
        </svg>
    </div>
    <!-- /go top button -->

    @include('site.partials.scripts')

</body>
</html>
