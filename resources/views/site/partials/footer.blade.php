<!-- Footer -->
<footer id="footer" class="clearfix home">
    <div class="container">
        <div class="footer-main">
            <div class="row">
                <!-- About Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>About Novauto</h4>
                        </div>
                        <div class="footer-heading-mobie">
                            <h4>About Novauto</h4>
                        </div>
                        <ul class="box-menu tf-collapse-content">
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Our Story</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">News & Press</a></li>
                            <li><a href="#">Investors</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Services Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>Services</h4>
                        </div>
                        <div class="footer-heading-mobie">
                            <h4>Services</h4>
                        </div>
                        <ul class="box-menu tf-collapse-content">
                            <li><a href="#">Browse Inventory</a></li>
                            <li><a href="#">Get Trade-in Value</a></li>
                            <li><a href="#">Apply for Financing</a></li>
                            <li><a href="#">Schedule Service</a></li>
                            <li><a href="#">Vehicle History</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Support Section -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="widget widget-menu footer-col-block">
                        <div class="footer-heading-desktop">
                            <h4>Support</h4>
                        </div>
                        <div class="footer-heading-mobie">
                            <h4>Support</h4>
                        </div>
                        <ul class="box-menu tf-collapse-content">
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Contact Support</a></li>
                            <li><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>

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
                                @php
                                    $socialLinks = \App\Models\Setting::getSocialLinks();
                                @endphp

                                @if(isset($socialLinks['email']) && $socialLinks['email'])
                                <p class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <a href="mailto:{{ $socialLinks['email'] }}">{{ $socialLinks['email'] }}</a>
                                </p>
                                @endif

                                @if(isset($socialLinks['tel']) && $socialLinks['tel'])
                                <p class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <a href="tel:{{ $socialLinks['tel'] }}">{{ $socialLinks['tel'] }}</a>
                                </p>
                                @endif

                                @if(isset($socialLinks['address']) && $socialLinks['address'])
                                <p class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $socialLinks['address'] }}</span>
                                </p>
                                @endif

                                <div class="social-media">
                                    @if(isset($socialLinks['instagram']) && $socialLinks['instagram'])
                                        <a href="{{ $socialLinks['instagram'] }}" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                                    @endif
                                    @if(isset($socialLinks['twitter']) && $socialLinks['twitter'])
                                        <a href="{{ $socialLinks['twitter'] }}" class="social-link" target="_blank"><i class="fab fa-twitter"></i></a>
                                    @endif
                                    @if(isset($socialLinks['facebook']) && $socialLinks['facebook'])
                                        <a href="{{ $socialLinks['facebook'] }}" class="social-link" target="_blank"><i class="fab fa-facebook"></i></a>
                                    @endif
                                </div>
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
                        <a href="index-2.html">
                            <svg width="200" height="40" viewBox="0 0 200 40" xmlns="http://www.w3.org/2000/svg">
                                <text x="10" y="28" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="#ffffff">
                                    021Auto
                                </text>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="footer-bottom-right flex-six flex-wrap">
                        <div class="title-bottom center">© 2024 {{ \App\Models\Setting::getSiteTitle() }}. All rights reserved</div>
                        <div class="icon-social box-3 text-color-1">
                            @php
                                $socialLinks = \App\Models\Setting::getSocialLinks();
                            @endphp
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
