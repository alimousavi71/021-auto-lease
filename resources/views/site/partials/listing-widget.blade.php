<!-- Widget List Car -->
<section class="tf-section3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section flex align-center justify-space flex-wrap gap-20">
                    <h2 class="wow fadeInUpSmall" data-wow-delay="0.2s" data-wow-duration="1000ms">
                        Used Cars by Budget
                    </h2>
                    <a href="{{ route('cars.index') }}" class="tf-btn-arrow wow fadeInUpSmall" data-wow-delay="0.2s"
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
                                @forelse ($cars as $car)
                                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                        <x-car-listing-card
                                            :car-id="$car->id"
                                            :title="$car->name"
                                            :year="$car->year"
                                            :dealer-price="$car->dealer_price"
                                            :monthly-payment="$car->monthly_payment"
                                            :due-at-signing="$car->due_at_signing"
                                            :term-months="$car->term_months"
                                            :mileage="$car->miles_per_year"
                                            :image-url="$car->primaryImageSingle ? asset('storage/' . $car->primaryImageSingle->image_path) : null"
                                            :detail-url="route('cars.show', $car->slug)"
                                            :whatsapp-number="1234567890"
                                            :image-count="$car->images->count()"
                                            :is-featured="$car->is_featured" />
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <h4>No cars available at the moment</h4>
                                            <p>Please check back later for new listings.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Widget List Car -->
