@extends('layouts.site')

@section('content')
<section class="flat-title">
                <div class="container2">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title-inner style">
                                <div class="title-group fs-12"><a class="home fw-6 text-color-3"
                                        href="{{ route('site.index') }}">Home</a>
                                        <span>Frequently asked questions</span></div>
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
                                <h1 class="heading-listing">Frequently asked questions</h1>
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
                        @foreach($categories as $category)
                        <div class="col-lg-12 mb-50">
                            <h2 class="mb-40">{{ $category->name }}</h2>
                            @if($category->description)
                                <p class="mb-30">{{ $category->description }}</p>
                            @endif
                            <div class="flat-accordion">
                                @foreach($category->activeFaqs as $faq)
                                <div class="flat-toggle style-2">
                                    <div class="toggle-title flex align-center">
                                        <h5 class="fw-6">{{ $faq->question }}</h5>
                                        <div class="btn-toggle">
                                            <i class="fas fa-chevron-down toggle-icon"></i>
                                        </div>
                                    </div>
                                    <div class="toggle-content section-desc">
                                        <p class="texts">{!! nl2br(e($faq->answer)) !!}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>

            </section>
@endsection
