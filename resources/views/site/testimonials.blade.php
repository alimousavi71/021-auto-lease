@extends('layouts.site')

@section('content')
<section class="flat-title">
    <div class="container2">
        <div class="row">
            <div class="col-lg-12">
                <div class="title-inner style">
                    <div class="title-group fs-12">
                        <a class="home fw-6 text-color-3" href="{{ route('site.index') }}">Home</a>
                        <span>Testimonials</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="tf-section3 flat-property">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-heading flex-two flex-wrap gap-20">
                    <div class="heading-content">
                        <h1 class="heading-listing">{{ $testimonialTitle ?? 'What Our Customers Say' }}</h1>
                        @if($testimonialDescription)
                            <p class="section-description">{{ $testimonialDescription }}</p>
                        @endif
                    </div>
                    <div class="social-listing flex-six flex-wrap">
                        <p>Contact us:</p>
                        <div class="icon-social style1">
                            @if(isset($socialLinks['facebook']) && $socialLinks['facebook'])
                                <a href="{{ $socialLinks['facebook'] }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(isset($socialLinks['linkedin']) && $socialLinks['linkedin'])
                                <a href="{{ $socialLinks['linkedin'] }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                            @if(isset($socialLinks['twitter']) && $socialLinks['twitter'])
                                <a href="{{ $socialLinks['twitter'] }}" target="_blank"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if(isset($socialLinks['instagram']) && $socialLinks['instagram'])
                                <a href="{{ $socialLinks['instagram'] }}" target="_blank"><i class="fab fa-instagram"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($testimonials))
            <div class="row">
                @foreach($testimonials as $testimonial)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="testimonial-card">
                            <div class="testimonial-content">
                                <p class="testimonial-text">{{ $testimonial['comment'] ?? '' }}</p>
                            </div>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    @if(isset($testimonial['customer_avatar']) && $testimonial['customer_avatar'])
                                        <img src="{{ $testimonial['customer_avatar'] }}" alt="{{ $testimonial['customer_name'] ?? 'Customer' }}" class="avatar-img">
                                    @else
                                        <div class="user-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="author-info">
                                    <h4 class="author-name">{{ $testimonial['customer_name'] ?? 'Anonymous' }}</h4>
                                    @if(isset($testimonial['customer_description']) && $testimonial['customer_description'])
                                        <p class="author-position">{{ $testimonial['customer_description'] }}</p>
                                    @endif
                                    <div class="rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= ($testimonial['rating'] ?? 5) ? 'filled' : 'empty' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col-lg-12">
                    <div class="no-testimonials">
                        <div class="no-testimonials-content">
                            <i class="fas fa-comments"></i>
                            <h3>No Testimonials Yet</h3>
                            <p>We're working on collecting customer testimonials. Check back soon!</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
