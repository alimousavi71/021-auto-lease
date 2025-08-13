@props([
    'carId',
    'title',
    'year',
    'dealerPrice',
    'monthlyPayment',
    'dueAtSigning',
    'termMonths',
    'mileage',
    'imageUrl',
    'detailUrl',
    'whatsappNumber',
    'imageCount',
    'isFeatured',
    'extraClass'
])

<div class="box-car-list hv-one {{ $extraClass ?? '' }}">
    <div class="image-group relative">
        <div class="top flex-two">
            <ul class="d-flex gap-8">
                @if($isFeatured ?? false)
                    <li class="flag-tag success">Featured</li>
                @endif
            </ul>
            <div class="year flag-tag">{{ $year ?? 'N/A' }}</div>
        </div>

        <div class="img-style">
            <a href="{{ $detailUrl ?? '#' }}">
                @if(!empty($imageUrl))
                    @if(str_starts_with($imageUrl, 'storage/'))
                        {{-- For uploaded images from storage --}}
                        <img class="lazyload"
                            data-src="{{ asset('storage/' . str_replace('storage/', '', $imageUrl)) }}"
                            src="{{ asset('storage/' . str_replace('storage/', '', $imageUrl)) }}"
                            alt="{{ $title ?? 'Car' }} - Car Listing Image">
                    @else
                        {{-- For default images from assets --}}
                        <img class="lazyload"
                            data-src="{{ asset($imageUrl) }}"
                            src="{{ asset($imageUrl) }}"
                            alt="{{ $title ?? 'Car' }} - Car Listing Image">
                    @endif
                @else
                    <div class="car-placeholder">
                        <i class="fas fa-car"></i>
                        <span>No Image Available</span>
                    </div>
                @endif
            </a>
        </div>
    </div>

    <div class="content">
        <!-- Car Name Section -->
        <div class="car-name-section">
            <h3 class="car-title">
                <a href="{{ $detailUrl ?? '#' }}">
                    {{ $title ?? 'Car Model' }}
                </a>
            </h3>
        </div>

        <div class="financial-info">
            <div class="info-row flex justify-space align-center">
                <span class="label">Dealer Price:</span>
                <span class="value strikethrough text-muted">${{ number_format($dealerPrice ?? 0) }}.00</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Monthly Payment:</span>
                <span class="value text-color-3 fw-5">${{ number_format($monthlyPayment ?? 0) }}.00</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Due at Signing:</span>
                <span class="value">${{ number_format($dueAtSigning ?? 0) }}.00</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Term:</span>
                <span class="value">{{ $termMonths ?? 0 }} months</span>
            </div>
            <div class="info-row flex justify-space align-center">
                <span class="label">Miles:</span>
                <span class="value">{{ number_format($mileage ?? 0) }}</span>
            </div>
        </div>

        <div class="action-buttons flex justify-space align-center gap-10">
            <a href="{{ $detailUrl ?? '#' }}" class="view-car-btn btn-primary">
                <i class="fas fa-eye"></i>
                <span>View Car</span>
            </a>
            <a href="https://wa.me/{{ $whatsappNumber ?? '1234567890' }}" class="whatsapp-btn btn-whatsapp">
                <i class="fab fa-whatsapp"></i>
                <span>WhatsApp Call</span>
            </a>
        </div>
    </div>
</div>
