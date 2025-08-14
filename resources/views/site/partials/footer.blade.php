<!-- Footer -->
<footer id="footer" class="clearfix home">
    <div class="container">
        <div class="footer-main">
            <div class="row">
                                @if(isset($footerMenu['about']))
                <!-- About Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>{{ $footerMenu['about']['title'] }}</h4>
                        </div>
                        <ul class="box-menu tf-collapse-content">
                            @foreach($footerMenu['about']['links'] as $link)
                                <li><a href="{{ $link['url'] }}">{{ $link['text'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                @if(isset($footerMenu['services']))
                <!-- Services Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>{{ $footerMenu['services']['title'] }}</h4>
                        </div>
                        <ul class="box-menu tf-collapse-content">
                            @foreach($footerMenu['services']['links'] as $link)
                                <li><a href="{{ $link['url'] }}">{{ $link['text'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                @if(isset($footerMenu['support']))
                <!-- Support Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>{{ $footerMenu['support']['title'] }}</h4>
                        </div>
                        <ul class="box-menu tf-collapse-content">
                            @foreach($footerMenu['support']['links'] as $link)
                                <li><a href="{{ $link['url'] }}">{{ $link['text'] }}</a></li>
                            @endforeach
                            <li><a href="{{ route('site.testimonials') }}">Testimonials</a></li>
                        </ul>
                    </div>
                </div>
                @endif

                <!-- Contact Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>Contact Us</h4>
                        </div>
                        <div class="footer-heading-mobie">
                            <h4>Contact Us</h4>
                        </div>
                        <div class="tf-collapse-content">
                            <div class="contact-info">
                                @if(isset($socialLinks['email']) && $socialLinks['email'])
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <a href="mailto:{{ $socialLinks['email'] }}">{{ $socialLinks['email'] }}</a>
                                </div>
                                @endif

                                @if(isset($socialLinks['tel']) && $socialLinks['tel'])
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <a href="tel:{{ $socialLinks['tel'] }}">{{ $socialLinks['tel'] }}</a>
                                </div>
                                @endif

                                @if(isset($socialLinks['address']) && $socialLinks['address'])
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $socialLinks['address'] }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="logo-footer style box-1">
                        <a href="{{ route('site.index') }}">
                            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="021 AUTO LEASING" width="200" height="40">
                        </a>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="footer-bottom-right flex-six flex-wrap">
                        <div class="title-bottom center">© 2024 {{ $siteTitle }}. All rights reserved</div>
                        <div class="icon-social box-3 text-color-1">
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
                            @if(isset($socialLinks['youtube']) && $socialLinks['youtube'])
                                <a href="{{ $socialLinks['youtube'] }}" target="_blank"><i class="fab fa-youtube"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- /Footer -->
