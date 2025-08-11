<!-- Widget List Car -->
<section class="tf-section3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section flex align-center justify-space flex-wrap gap-20">
                    <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                        Used Cars by Budget
                    </h2>
                    <a href="blog-grid.html" class="tf-btn-arrow wow fadeInUpSmall" data-wow-delay="0.2s"
                        data-wow-duration="1000ms">
                        View all<i class="icon-autodeal-btn-right"></i>
                    </a>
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
                                        <x-car-listing-card
                                            :car-id="$i"
                                            :title="'Car Model ' . $i"
                                            :year="2024"
                                            :dealer-price="442 + ($i * 50)"
                                            :monthly-payment="352 + ($i * 25)"
                                            :due-at-signing="2000 + ($i * 100)"
                                            :term-months="36 + ($i % 12)"
                                            :mileage="10000 + ($i * 1000)"
                                            image-url="assets/images/car/car.jpg"
                                            detail-url="listing-detail-v1.html"
                                            whatsapp-number="1234567890"
                                            :image-count="6"
                                            :is-featured="true" />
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
<!-- /Widget List Car -->
