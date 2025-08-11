<!-- Testimonials Section -->
<section class="tf-section bg-1" id="testimonials">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section center">
                    <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                        {{ $testimonialTitle }}
                    </h2>
                    @if($testimonialDescription)
                    <p class="mt-18 wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                        {{ $testimonialDescription }}
                    </p>
                    @endif
                </div>
            </div>

            <div class="col-lg-12">
                <div dir="ltr" class="swiper-container carousel-7 overflow-hidden">
                    <div class="swiper-wrapper">
                        @if(!empty($testimonials) && is_array($testimonials))
                            @foreach($testimonials as $index => $testimonial)
                                <div class="swiper-slide">
                                    <div class="tf-testimonial style-2 box-tes">
                                        <p class="fs-16 lh-22 text-color-2">
                                            "{{ $testimonial['comment'] ?? '' }}"
                                        </p>
                                        <div class="author-box flex">
                                            <div class="images">
                                                @if(!empty($testimonial['customer_avatar']))
                                                    <img class="ls-is-cached lazyloaded"
                                                        data-src="{{ $testimonial['customer_avatar'] }}"
                                                        src="{{ $testimonial['customer_avatar'] }}"
                                                        alt="{{ $testimonial['customer_name'] ?? 'Customer' }} testimonial">
                                                @else
                                                    <img class="ls-is-cached lazyloaded"
                                                        data-src="{{ asset('assets/images/author/avt-cm1.jpg') }}"
                                                        src="{{ asset('assets/images/author/avt-cm1.jpg') }}"
                                                        alt="{{ $testimonial['customer_name'] ?? 'Customer' }} testimonial">
                                                @endif
                                            </div>
                                            <div class="content">
                                                <h5>{{ $testimonial['customer_name'] ?? 'Anonymous Customer' }}</h5>
                                                @if(!empty($testimonial['customer_description']))
                                                    <p class="fs-12 lh-16">{{ $testimonial['customer_description'] }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Default testimonial if no testimonials are set -->
                            <div class="swiper-slide">
                                <div class="tf-testimonial style-2 box-tes">
                                    <p class="fs-16 lh-22 text-color-2">
                                        "My experience with auto sales services has exceeded expectations. They efficiently manage the entire process with a professional and attentive approach in every situation."
                                    </p>
                                    <div class="author-box flex">
                                        <div class="images">
                                            <img class="ls-is-cached lazyloaded"
                                                data-src="{{ asset('assets/images/author/avt-cm1.jpg') }}"
                                                src="{{ asset('assets/images/author/avt-cm1.jpg') }}"
                                                alt="Customer testimonial">
                                        </div>
                                        <div class="content">
                                            <h5>Sample Customer</h5>
                                            <p class="fs-12 lh-16">Happy Customer</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="swiper-pagination3"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Testimonials Section -->
