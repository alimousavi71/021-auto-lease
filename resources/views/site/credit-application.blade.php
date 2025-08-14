@extends('layouts.site')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/credit-application.css') }}">
@endsection

@section('scripts')
<script src="{{ asset('assets/js/credit-application.js') }}"></script>
@endsection

@section('content')
<section class="flat-title">
    <div class="container2">
        <div class="row">
            <div class="col-lg-12">
                <div class="title-inner style">
                    <div class="title-group fs-12">
                        <a class="home fw-6 text-color-3" href="{{ route('site.index') }}">Home</a>
                        <span>Credit Application</span>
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
                    <h1 class="heading-listing">Credit Application</h1>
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

                    <form action="{{ route('credit-application.store') }}" method="POST" enctype="multipart/form-data" class="credit-application-form">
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
                                        <label for="birthday">Date of Birth <span class="required">*</span></label>
                                        <input type="date" id="birthday" name="birthday" class="form-control" value="{{ old('birthday') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="social_security_number">Social Security Number <span class="required">*</span></label>
                                        <input type="text" id="social_security_number" name="social_security_number" class="form-control" value="{{ old('social_security_number') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Current Address <span class="required">*</span></label>
                                        <input type="text" id="address" name="address" class="form-control" value="{{ old('address') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Housing Information -->
                        <div class="form-section">
                            <h3>Housing Information</h3>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="rent_or_own">Do you rent or own? <span class="required">*</span></label>
                                        <select id="rent_or_own" name="rent_or_own" class="form-control" required>
                                            <option value="">Select...</option>
                                            <option value="Rent" {{ old('rent_or_own') == 'Rent' ? 'selected' : '' }}>Rent</option>
                                            <option value="Own" {{ old('rent_or_own') == 'Own' ? 'selected' : '' }}>Own</option>
                                            <option value="Living with parents/friends" {{ old('rent_or_own') == 'Living with parents/friends' ? 'selected' : '' }}>Living with parents/friends</option>
                                            <option value="Other" {{ old('rent_or_own') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="monthly_housing_payment">Monthly Housing Payment ($) <span class="required">*</span></label>
                                        <input type="number" id="monthly_housing_payment" name="monthly_housing_payment" class="form-control" value="{{ old('monthly_housing_payment') }}" step="0.01" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="residence_duration">How long at current residence? <span class="required">*</span></label>
                                        <input type="text" id="residence_duration" name="residence_duration" class="form-control" value="{{ old('residence_duration') }}" placeholder="e.g., 2 years" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Employment Information -->
                        <div class="form-section">
                            <h3>Employment Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employer_name">Employer Name <span class="required">*</span></label>
                                        <input type="text" id="employer_name" name="employer_name" class="form-control" value="{{ old('employer_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="job_title">Job Title <span class="required">*</span></label>
                                        <input type="text" id="job_title" name="job_title" class="form-control" value="{{ old('job_title') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employment_duration">How long employed? <span class="required">*</span></label>
                                        <input type="text" id="employment_duration" name="employment_duration" class="form-control" value="{{ old('employment_duration') }}" placeholder="e.g., 3 years" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gross_monthly_income">Gross Monthly Income ($) <span class="required">*</span></label>
                                        <input type="number" id="gross_monthly_income" name="gross_monthly_income" class="form-control" value="{{ old('gross_monthly_income') }}" step="0.01" min="0" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="work_phone_number">Work Phone Number <span class="required">*</span></label>
                                        <input type="tel" id="work_phone_number" name="work_phone_number" class="form-control" value="{{ old('work_phone_number') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="work_address">Work Address <span class="required">*</span></label>
                                        <input type="text" id="work_address" name="work_address" class="form-control" value="{{ old('work_address') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="additional_income">Additional Income (if any)</label>
                                        <textarea id="additional_income" name="additional_income" class="form-control" rows="3">{{ old('additional_income') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Application Type -->
                        <div class="form-section">
                            <h3>Application Type</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="applicant_type">I am applying as: <span class="required">*</span></label>
                                        <select id="applicant_type" name="applicant_type" class="form-control" required>
                                            <option value="">Select...</option>
                                            <option value="Primary applicant" {{ old('applicant_type') == 'Primary applicant' ? 'selected' : '' }}>Primary applicant</option>
                                            <option value="Cosigner" {{ old('applicant_type') == 'Cosigner' ? 'selected' : '' }}>Cosigner</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Document Uploads -->
                        <div class="form-section">
                            <h3>Required Documents</h3>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="driver_license_front">Driver's License (Front) <span class="required">*</span></label>
                                        <input type="file" id="driver_license_front" name="driver_license_front" class="form-control" accept="image/*,.pdf" required>
                                        <small class="form-text text-muted">Upload front side of your driver's license</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="driver_license_back">Driver's License (Back) <span class="required">*</span></label>
                                        <input type="file" id="driver_license_back" name="driver_license_back" class="form-control" accept="image/*,.pdf" required>
                                        <small class="form-text text-muted">Upload back side of your driver's license</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="insurance_proof">Proof of Insurance <span class="required">*</span></label>
                                        <input type="file" id="insurance_proof" name="insurance_proof" class="form-control" accept="image/*,.pdf" required>
                                        <small class="form-text text-muted">Upload your current insurance card</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Credit Information -->
                        <div class="form-section">
                            <h3>Credit Information</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="credit_card_information">Credit Card Information <span class="required">*</span></label>
                                        <textarea id="credit_card_information" name="credit_card_information" class="form-control" rows="3" placeholder="Please provide details about your credit cards, loans, or other credit accounts" required>{{ old('credit_card_information') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 021 Auto Leasing Information -->
                        <div class="form-section">
                            <h3>021 Auto Leasing Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="currently_working_with_nova_pro">Are you currently working with 021 Auto Leasing? <span class="required">*</span></label>
                                        <select id="currently_working_with_nova_pro" name="currently_working_with_nova_pro" class="form-control" required>
                                            <option value="">Select...</option>
                                            <option value="Yes" {{ old('currently_working_with_nova_pro') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ old('currently_working_with_nova_pro') == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employer_phone_number">Employer Phone Number <span class="required">*</span></label>
                                        <input type="tel" id="employer_phone_number" name="employer_phone_number" class="form-control" value="{{ old('employer_phone_number') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="employer_address">Employer Address <span class="required">*</span></label>
                                        <input type="text" id="employer_address" name="employer_address" class="form-control" value="{{ old('employer_address') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Signature -->
                        <div class="form-section">
                            <h3>Electronic Signature</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="signature">Sign below: <span class="required">*</span></label>
                                        <div class="signature-pad-container">
                                            <canvas id="signature-pad" class="signature-pad" width="500" height="200"></canvas>
                                            <input type="hidden" id="signature" name="signature" value="{{ old('signature') }}" required>
                                            <div class="signature-controls">
                                                <button type="button" id="clear-signature" class="btn btn-secondary">
                                                    <i class="fas fa-undo"></i> Clear Signature
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Draw your signature in the box above. By signing, you agree to the terms and conditions and authorize us to pull your credit report.</small>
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
                                    <button type="submit" class="btn btn-primary btn-lg">Submit Credit Application</button>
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
