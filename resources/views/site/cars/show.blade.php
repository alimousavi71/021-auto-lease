@extends('layouts.site')

@section('content')
    <section class="flat-title mb-40">
        <div class="container2">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-inner style">
                        <div class="title-group fs-12">
                            <a class="home fw-6 text-color-3" href="{{ route('site.index') }}">Home</a>
                            <span>→</span>
                            <a class="fw-6 text-color-3" href="{{ route('cars.index') }}">Car List</a>
                            <span>→</span>
                            <span>{{ $car->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tf-section3 listing-detail style-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing-detail-wrap">
                        @if($car->images->count() > 0)
                            <div dir="ltr" class="swiper mainslider slider home mb-40">
                                <div class="swiper-wrapper">
                                    @foreach($car->images as $image)
                                        <div class="swiper-slide">
                                            <div class="image-list-details">
                                                <a class="image" href="{{ asset('storage/' . $image->image_path) }}"
                                                    data-fancybox="gallery">
                                                    <img class="lazyload" data-src="{{ asset('storage/' . $image->image_path) }}"
                                                        src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $car->name }}">
                                                </a>
                                                <div class="specs-features-wrap flex-three">
                                                    <a class="specs-features" href="{{ asset('storage/' . $image->image_path) }}"
                                                        data-fancybox="gallery">
                                                        <div class="icon">
                                                            <i class="fas fa-images"></i>
                                                        </div>
                                                        <span class="fw-5 font text-color-2 lh-16">All images</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="swiper-button-next style-3"></div>
                                <div class="swiper-button-prev style-3"></div>
                            </div>
                        @else
                            <div class="image-list-details mb-40">
                                <div class="car-placeholder-large">
                                    <i class="fas fa-car"></i>
                                    <span>No Image Available</span>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-lg-12">
                                <div data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="0"
                                    class="scrollspy-example" tabindex="0">
                                    @if($car->description)
                                        <div class="listing-description mb-40">
                                            <div class="tfcl-listing-header">
                                                <h2>Description</h2>
                                            </div>
                                            <div class="tfcl-listing-info mt-30">
                                                {!! nl2br(e($car->description)) !!}
                                            </div>
                                        </div>
                                    @endif

                                    <div class="listing-description footer-col-block" id="scrollspyHeading1">
                                        <div class="footer-heading-desktop">
                                            <h2>Car overview</h2>
                                        </div>
                                        <div class="footer-heading-mobie listing-details-mobie">
                                            <h2>Car overview</h2>
                                        </div>
                                        <div class="tfcl-listing-info tf-collapse-content mt-30">
                                            <div class="row">
                                                @if($car->condition)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-car"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Condition:</span>
                                                                <p class="listing-info-value">{{ $car->condition }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->cylinders)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-fill-drip"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Cylinders:</span>
                                                                <p class="listing-info-value">{{ $car->cylinders }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->stock_number)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-home"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Stock Number:</span>
                                                                <p class="listing-info-value">{{ $car->stock_number }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->fuel_type)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-gas-pump"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Fuel Type:</span>
                                                                <p class="listing-info-value">{{ $car->fuel_type }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->vin_number)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-list-ol"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">VIN Number:</span>
                                                                <p class="listing-info-value">{{ $car->vin_number }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->doors)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-door-open"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Doors:</span>
                                                                <p class="listing-info-value">{{ $car->doors }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->year)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-calendar-alt"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Year:</span>
                                                                <p class="listing-info-value">{{ $car->year }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->color)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-palette"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Color:</span>
                                                                <p class="listing-info-value">{{ $car->color }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->seats)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-chair"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Seats:</span>
                                                                <p class="listing-info-value">{{ $car->seats }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->transmission)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-cogs"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Transmission:</span>
                                                                <p class="listing-info-value">{{ $car->transmission }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->city_mpg)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-city"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">City MPG:</span>
                                                                <p class="listing-info-value">{{ $car->city_mpg }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->engine_size)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-engine"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Engine Size:</span>
                                                                <p class="listing-info-value">{{ $car->engine_size }}L</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->highway_mpg)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-road"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Highway MPG:</span>
                                                                <p class="listing-info-value">{{ $car->highway_mpg }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($car->drive_type)
                                                    <div class="col-xl-6 col-md-6 item">
                                                        <div class="inner listing-infor-box">
                                                            <div class="icon">
                                                                <i class="fas fa-sync-alt"></i>
                                                            </div>
                                                            <div class="content-listing-info">
                                                                <span class="listing-info-title">Drive Type:</span>
                                                                <p class="listing-info-value">{{ $car->drive_type }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    @if($car->features->count() > 0)
                                        <div class="listing-line"></div>
                                        <div class="listing-features footer-col-block" id="scrollspyHeading2">
                                            <div class="footer-heading-desktop mb-30">
                                                <h2>Features</h2>
                                            </div>
                                            <div class="footer-heading-mobie listing-details-mobie mb-30">
                                                <h2>Features</h2>
                                            </div>
                                            <div class="features-inner tf-collapse-content">
                                                <div class="inner">
                                                    @foreach($car->features as $feature)
                                                        <div class="listing-feature-wrap flex">
                                                            <i class="fas fa-check"></i>
                                                            <p>{{ $feature->name }}</p>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="overlay-siderbar-mobie"></div>
                    <div class="listing-sidebar">
                        <div class="widget-listing mb-40">
                            <div class="heading-widget">
                                <h2 class="title">{{ $car->name }}</h2>
                                <div class="money text-color-3 font">${{ number_format($car->monthly_payment, 2) }}/month</div>
                                @if($car->dealer_price)
                                    <div class="dealer-price text-muted">Dealer Price: ${{ number_format($car->dealer_price, 2) }}</div>
                                @endif
                                @if($car->due_at_signing)
                                    <div class="due-at-signing text-muted">Due at Signing: ${{ number_format($car->due_at_signing, 2) }}</div>
                                @endif
                                @if($car->term_months)
                                    <div class="term-months text-muted">Term: {{ $car->term_months }} months</div>
                                @endif
                                @if($car->miles_per_year)
                                    <div class="miles-per-year text-muted">Miles per Year: {{ number_format($car->miles_per_year) }}</div>
                                @endif
                            </div>
                        </div>

                                                @if($relatedCars->count() > 0)
                            <div class="widget-listing">
                                <div class="listing-header mb-30">
                                    <h3>Recommended Used Cars</h3>
                                    <p>Showing {{ $relatedCars->count() }} more cars you might like</p>
                                </div>
                                <div class="listing-recommended mb-30">
                                    @foreach($relatedCars->take(4) as $relatedCar)
                                        <div class="item flex">
                                            <div class="image">
                                                @if($relatedCar->images->count() > 0)
                                                    <img class="lazyload" data-src="{{ asset('storage/' . $relatedCar->images->first()->image_path) }}"
                                                        src="{{ asset('storage/' . $relatedCar->images->first()->image_path) }}" alt="{{ $relatedCar->name }}">
                                                @else
                                                    <div class="car-placeholder-small">
                                                        <i class="fas fa-car"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="content">
                                                <h6><a href="{{ route('cars.show', $relatedCar->slug) }}">{{ $relatedCar->name }}</a></h6>
                                                <p class="fs-14 fw-7 text-color-2 font-1">${{ number_format($relatedCar->monthly_payment, 2) }}/month</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <a href="{{ route('cars.index') }}" class="fs-16 fw-5 font text-color-3 lh-22">View more cars <i class="icon-autodeal-view-more"></i></a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
