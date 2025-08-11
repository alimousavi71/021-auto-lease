@props([
    'carId' => 1,
    'title' => 'Car Model',
    'year' => 2024,
    'dealerPrice' => 50000,
    'monthlyPayment' => 400,
    'dueAtSigning' => 2500,
    'termMonths' => 36,
    'mileage' => 12000,
    'imageUrl' => 'assets/images/car/car.jpg',
    'detailUrl' => 'listing-detail-v1.html',
    'whatsappNumber' => '1234567890',
    'imageCount' => 6,
    'isFeatured' => true,
    'extraClass' => ''
])

<div class="box-car-list hv-one {{ $extraClass }}">
    <div class="image-group relative">
        <div class="top flex-two">
            <ul class="d-flex gap-8">
                @if($isFeatured)
                    <li class="flag-tag success">Featured</li>
                @endif
                <li class="flag-tag style-1">
                    <div class="icon">
                        <i class="fas fa-images"></i>
                    </div>
                    {{ $imageCount }}
                </li>
            </ul>
            <div class="year flag-tag">{{ $year }}</div>
        </div>

        <div class="img-style">
            <a href="{{ $detailUrl }}">
                <img class="lazyload"
                    data-src="{{ asset($imageUrl) }}"
                    src="{{ asset($imageUrl) }}"
                    alt="{{ $title }} - Car Listing Image">
            </a>
        </div>
    </div>

    <div class="content">
        <!-- Car Name Section -->
        <div class="car-name-section">
            <h3 class="car-title">
                <a href="{{ $detailUrl }}">
                    {{ $title }}
                </a>
            </h3>
        </div>

        <div class="financial-info">
            <div class="info-row flex justify-space align-center">
                <span class="label">Dealer Price:</span>
                <span class="value strikethrough text-muted">${{ number_format($dealerPrice) }}.00</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Monthly Payment:</span>
                <span class="value text-color-3 fw-5">${{ number_format($monthlyPayment) }}.00</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Due at Signing:</span>
                <span class="value">${{ number_format($dueAtSigning) }}.00</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Term:</span>
                <span class="value">{{ $termMonths }} months</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Miles:</span>
                <span class="value">{{ number_format($mileage) }}</span>
            </div>
        </div>

        <div class="action-buttons flex justify-space align-center gap-10">
            <a href="{{ $detailUrl }}" class="view-car-btn btn-primary">
                <i class="fas fa-eye"></i>
                <span>View Car</span>
            </a>
            <a href="https://wa.me/{{ $whatsappNumber }}" class="whatsapp-btn btn-whatsapp">
                <i class="fab fa-whatsapp"></i>
                <span>WhatsApp Call</span>
            </a>
        </div>
    </div>
</div>
