<!-- Services Section -->
<section class="tf-section3" id="services">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section center">
                    <h2 class="text-dark wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                        {{ $serviceTitle }}
                    </h2>
                    @if($serviceDescription)
                    <p class="text-secondary wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                        {{ $serviceDescription }}
                    </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="row section-icon-list z-2 relative">
            <div class="col-lg-12">
                <div class="swiper-container overflow-visible tf-sw-mobile4" data-preview="4" data-space="30">
                    <div class="swiper-wrapper grid-sw-4">
                        @if(!empty($services) && is_array($services))
                            @foreach($services as $index => $service)
                                <div class="swiper-slide">
                                    <div class="tf-icon-box style-1">
                                        <div class="icon">
                                            @if(!empty($service['service_icon']))
                                                <i class="{{ $service['service_icon'] }}" style="font-size: 60px; color: currentColor;"></i>
                                            @else
                                                <i class="fas fa-cog" style="font-size: 60px; color: currentColor;"></i>
                                            @endif
                                        </div>
                                        <div class="content">
                                            <h3>{{ $service['service_title'] ?? 'Service' }}</h3>
                                            <p>{{ $service['service_description'] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Default service if no services are set -->
                            <div class="swiper-slide">
                                <div class="tf-icon-box style-1">
                                    <div class="icon">
                                        <i class="fas fa-search" style="font-size: 60px; color: currentColor;"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Browse Inventory</h3>
                                        <p>Find the ideal car for you and browse our affordable inventory.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="swiper-pagination3"></div>
            </div>
        </div>
    </div>
</section>
<!-- /Services Section -->
