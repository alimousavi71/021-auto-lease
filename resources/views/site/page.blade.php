@extends('layouts.site')

@section('title', $page->page_title ?: $page->name)
@section('description', $page->meta_description)
@section('keywords', $page->meta_keywords)

@push('styles')
<style>
/* Page Content Styling */
.page-content-dynamic {
    padding: 2rem 0;
    line-height: 1.6;
    color: #333;
}

.page-content-dynamic h1,
.page-content-dynamic h2,
.page-content-dynamic h3,
.page-content-dynamic h4,
.page-content-dynamic h5,
.page-content-dynamic h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #24272c;
    font-weight: 600;
}

.page-content-dynamic h1 {
    font-size: 2.5rem;
    border-bottom: 2px solid #dda93b;
    padding-bottom: 0.5rem;
}

.page-content-dynamic h2 {
    font-size: 2rem;
    color: #dda93b;
}

.page-content-dynamic h3 {
    font-size: 1.5rem;
}

.page-content-dynamic h4 {
    font-size: 1.25rem;
}

.page-content-dynamic p {
    margin-bottom: 1rem;
    font-size: 1rem;
}

.page-content-dynamic ul,
.page-content-dynamic ol {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.page-content-dynamic li {
    margin-bottom: 0.5rem;
}

.page-content-dynamic a {
    color: #dda93b;
    text-decoration: none;
    transition: color 0.3s ease;
}

.page-content-dynamic a:hover {
    color: #e65a00;
    text-decoration: underline;
}

.page-content-dynamic blockquote {
    border-left: 4px solid #dda93b;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #666;
}

.page-content-dynamic code {
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 3px;
    font-family: "Courier New", monospace;
    font-size: 0.9rem;
}

.page-content-dynamic pre {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 5px;
    overflow-x: auto;
    margin: 1rem 0;
}

.page-content-dynamic pre code {
    background: none;
    padding: 0;
}

/* Responsive page content */
@media (max-width: 768px) {
    .page-content-dynamic {
        padding: 1.5rem 0;
    }

    .page-content-dynamic h1 {
        font-size: 2rem;
    }

    .page-content-dynamic h2 {
        font-size: 1.75rem;
    }

    .page-content-dynamic h3 {
        font-size: 1.25rem;
    }

    .page-content-dynamic h4 {
        font-size: 1.1rem;
    }

    .page-content-dynamic p {
        font-size: 0.95rem;
    }
}

@media (max-width: 480px) {
    .page-content-dynamic {
        padding: 1rem 0;
    }

    .page-content-dynamic h1 {
        font-size: 1.75rem;
    }

    .page-content-dynamic h2 {
        font-size: 1.5rem;
    }

    .page-content-dynamic h3 {
        font-size: 1.2rem;
    }

    .page-content-dynamic h4 {
        font-size: 1rem;
    }

    .page-content-dynamic p {
        font-size: 0.9rem;
    }
}
</style>
@endpush

@section('content')
<section class="flat-title">
    <div class="container2">
        <div class="row">
            <div class="col-lg-12">
                <div class="title-inner style">
                    <div class="title-group fs-12">
                        <a class="home fw-6 text-color-3" href="{{ route('site.index') }}">Home</a>
                        <span>{{ $page->name }}</span>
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
                    <h1 class="heading-listing">{{ $page->name }}</h1>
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

            <div class="col-lg-12">
                <div class="page-content-dynamic">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
