<!-- Widget List car -->
<section class="tf-section3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section flex align-center justify-space flex-wrap gap-20">
                    <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">Used Cars
                        by Budget</h2>
                    <a href="blog-grid.html" class="tf-btn-arrow wow fadeInUpSmall" data-wow-delay="0.2s"
                        data-wow-duration="1000ms">View all<i class="icon-autodeal-btn-right"></i></a>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="flat-tabs themesflat-tabs">
                    <div class="content-tab">
                        <div class="content-inner tab-content">
                            <!-- Bootstrap Grid Layout -->
                            <div class="row">
                                @for ($i = 1; $i <= 12; $i++)
                                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                    <div class="box-car-list hv-one">
                                        <div class="image-group relative ">
                                            <div class="top flex-two">
                                                <ul class="d-flex gap-8">
                                                    <li class="flag-tag success">Featured</li>
                                                    <li class="flag-tag style-1">
                                                        <div class="icon">
                                                            <i class="fas fa-images"></i>
                                                        </div>
                                                        6
                                                    </li>
                                                </ul>
                                                <div class="year flag-tag">2024</div>
                                            </div>

                                            <div class="img-style">
                                                <img class="lazyload"
                                                    data-src="{{ asset('assets/images/car/car.jpg') }}"
                                                    src="{{ asset('assets/images/car/car.jpg') }}" alt="image">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="text-address">
                                                <p class="text-color-3 font">Sedan</p>
                                            </div>
                                            <h5 class="link-style-1">
                                                <a href="listing-detail-v1.html">2017 BMW X{{ $i }} xDrive 20d xline</a>
                                            </h5>
                                            <div class="icon-box flex flex-wrap">
                                                <div class="icons flex-three">
                                                    <i class="fas fa-tachometer-alt"></i>
                                                    <span>{{ number_format(70000 + ($i * 2491)) }} kms</span>
                                                </div>
                                                <div class="icons flex-three">
                                                    <i class="fas fa-gas-pump"></i>
                                                    <span>{{ $i % 2 == 0 ? 'Diesel' : 'Petrol' }}</span>
                                                </div>
                                                <div class="icons flex-three">
                                                    <i class="fas fa-cogs"></i>
                                                    <span>{{ $i % 3 == 0 ? 'Manual' : 'Automatic' }}</span>
                                                </div>
                                            </div>
                                            <div class="money fs-20 fw-5 lh-25 text-color-3">${{ number_format(65000 + ($i * 8000)) }}
                                            </div>
                                            <div class="days-box flex justify-space align-center">
                                                <div class="img-author">
                                                    <img class="lazyload"
                                                        data-src="assets/images/author/avt{{ $i % 3 == 0 ? '-cm3' : ($i % 2 == 0 ? '-cm2' : '1') }}.jpg"
                                                        src="assets/images/author/avt{{ $i % 3 == 0 ? '-cm3' : ($i % 2 == 0 ? '-cm2' : '1') }}.jpg"
                                                        alt="image">
                                                    <span class="font text-color-2 fw-5">
                                                        @if($i % 3 == 0)
                                                            Miles Esther
                                                        @elseif($i % 2 == 0)
                                                            Black Marvin
                                                        @else
                                                            Kathryn Murphy
                                                        @endif
                                                    </span>
                                                </div>
                                                <a href="listing-detail-v1.html" class="view-car">View car</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
