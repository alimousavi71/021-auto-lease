@extends('layouts.site')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/credit-application.css') }}">
@endsection

@section('scripts')
<script src="{{ asset('assets/js/free-quote-request.js') }}"></script>
@endsection

@section('content')
<section class="flat-title">
    <div class="container2">
        <div class="row">
            <div class="col-lg-12">
                <div class="title-inner style">
                    <div class="title-group fs-12">
                        <a class="home fw-6 text-color-3" href="{{ route('site.index') }}">Home</a>
                        <span>Free Quote Request</span>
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
                    <h1 class="heading-listing">Free Quote Request</h1>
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

        <div class="row">
            <div class="col-lg-12">
                <div class="application-form-wrapper">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('free-quote-request.store') }}" method="POST" class="free-quote-request-form">
                        @csrf

                        <!-- Personal Information -->
                        <div class="form-section">
                            <h3>Personal Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="first_name">First Name <span class="required">*</span></label>
                                        <input type="text" id="first_name" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="last_name">Last Name <span class="required">*</span></label>
                                        <input type="text" id="last_name" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Address <span class="required">*</span></label>
                                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone_number">Phone Number <span class="required">*</span></label>
                                        <input type="tel" id="phone_number" name="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="zip_code">Zip Code <span class="required">*</span></label>
                                        <input type="text" id="zip_code" name="zip_code" class="form-control" value="{{ old('zip_code') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vehicle Information -->
                        <div class="form-section">
                            <h3>Vehicle Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="car_id">Select a Vehicle (Optional)</label>
                                        <select id="car_id" name="car_id" class="form-control">
                                            <option value="">Choose a vehicle...</option>
                                            @foreach(\App\Models\Car::all() as $car)
                                                <option value="{{ $car->id }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                                    {{ $car->name }} - {{ $car->year }} {{ $car->make }} {{ $car->model }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">If you know which vehicle you're interested in, please select it above.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Do you know which vehicle you want? <span class="required">*</span></label>
                                        <div class="radio-group">
                                            <div class="form-check">
                                                <input type="radio" id="know_vehicle_yes" name="know_vehicle" value="1" class="form-check-input" {{ old('know_vehicle') == '1' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="know_vehicle_yes">Yes, I know which vehicle I want</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" id="know_vehicle_no" name="know_vehicle" value="0" class="form-check-input" {{ old('know_vehicle') == '0' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="know_vehicle_no">No, I prefer to speak to 021 Auto Leasing</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Information -->
                        <div class="form-section">
                            <h3>Financial Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="credit_score">What is your credit score? <span class="required">*</span></label>
                                        <select id="credit_score" name="credit_score" class="form-control" required>
                                            <option value="">Select your credit score...</option>
                                            <option value="Excellent (720+)" {{ old('credit_score') == 'Excellent (720+)' ? 'selected' : '' }}>Excellent (720+)</option>
                                            <option value="Good (690-719)" {{ old('credit_score') == 'Good (690-719)' ? 'selected' : '' }}>Good (690-719)</option>
                                            <option value="Fair (630-689)" {{ old('credit_score') == 'Fair (630-689)' ? 'selected' : '' }}>Fair (630-689)</option>
                                            <option value="Poor (300-629)" {{ old('credit_score') == 'Poor (300-629)' ? 'selected' : '' }}>Poor (300-629)</option>
                                            <option value="I don't know" {{ old('credit_score') == 'I don\'t know' ? 'selected' : '' }}>I don't know</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Are you currently working with 021 Auto Leasing? <span class="required">*</span></label>
                                        <div class="radio-group">
                                            <div class="form-check">
                                                                                            <input type="radio" id="working_with_021_auto_leasing_yes" name="working_with_021_auto_leasing" value="1" class="form-check-input" {{ old('working_with_021_auto_leasing') == '1' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="working_with_021_auto_leasing_yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" id="working_with_021_auto_leasing_no" name="working_with_021_auto_leasing" value="0" class="form-check-input" {{ old('working_with_021_auto_leasing') == '0' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="working_with_021_auto_leasing_no">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Purchase Details -->
                        <div class="form-section">
                            <h3>Purchase Details</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="purchase_timeframe">When do you plan to purchase? <span class="required">*</span></label>
                                        <select id="purchase_timeframe" name="purchase_timeframe" class="form-control" required>
                                            <option value="">Select timeframe...</option>
                                            <option value="As soon as possible" {{ old('purchase_timeframe') == 'As soon as possible' ? 'selected' : '' }}>As soon as possible</option>
                                            <option value="Within 30 days" {{ old('purchase_timeframe') == 'Within 30 days' ? 'selected' : '' }}>Within 30 days</option>
                                            <option value="Within 60 days" {{ old('purchase_timeframe') == 'Within 60 days' ? 'selected' : '' }}>Within 60 days</option>
                                            <option value="Within 90 days" {{ old('purchase_timeframe') == 'Within 90 days' ? 'selected' : '' }}>Within 90 days</option>
                                            <option value="More than 90 days" {{ old('purchase_timeframe') == 'More than 90 days' ? 'selected' : '' }}>More than 90 days</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Are you trading in your current vehicle? <span class="required">*</span></label>
                                        <div class="radio-group">
                                            <div class="form-check">
                                                <input type="radio" id="trading_current_vehicle_yes" name="trading_current_vehicle" value="1" class="form-check-input" {{ old('trading_current_vehicle') == '1' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="trading_current_vehicle_yes">Yes</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" id="trading_current_vehicle_no" name="trading_current_vehicle" value="0" class="form-check-input" {{ old('trading_current_vehicle') == '0' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="trading_current_vehicle_no">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-section">
                            <h3>Additional Information</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="additional_information">Additional Information (Optional)</label>
                                        <textarea id="additional_information" name="additional_information" class="form-control" rows="4" placeholder="Please provide any additional information that might help us better assist you...">{{ old('additional_information') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CAPTCHA -->
                        <div class="form-section">
                            <h3>Security Verification</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="captcha">Security Code <span class="required">*</span></label>
                                        <div class="captcha-container">
                                            <div class="captcha-image">
                                                {!! captcha_img('clean') !!}
                                            </div>
                                            <div class="captcha-input-section">
                                                <input type="text" id="captcha" name="captcha" class="form-control" placeholder="Enter code" required>
                                                <button type="button" class="btn btn-secondary refresh-captcha" onclick="refreshCaptcha()">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Please enter the security code shown in the image.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-section">
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-lg">Submit Free Quote Request</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
