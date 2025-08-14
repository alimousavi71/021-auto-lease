<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCreditApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:credit_applications,email',
            'phone_number' => 'required|string|max:20',
            'birthday' => 'required|date',
            'social_security_number' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'rent_or_own' => 'required|in:Rent,Own,Living with parents/friends,Other',
            'monthly_housing_payment' => 'required|numeric|min:0',
            'residence_duration' => 'required|string|max:100',
            'employer_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'employment_duration' => 'required|string|max:100',
            'gross_monthly_income' => 'required|numeric|min:0',
            'work_phone_number' => 'required|string|max:20',
            'work_address' => 'required|string|max:500',
            'additional_income' => 'nullable|string',
            'applicant_type' => 'required|in:Primary applicant,Cosigner',
            'driver_license_front' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'driver_license_back' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'insurance_proof' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'credit_card_information' => 'required|string|max:500',
            'currently_working_with_nova_pro' => 'required|in:Yes,No',
            'employer_address' => 'required|string|max:500',
            'employer_phone_number' => 'required|string|max:20',
            'signature' => 'required|string|starts_with:data:image/png;base64,',
            'captcha' => 'required|captcha',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email has already been used for a credit application.',
            'phone_number.required' => 'Phone number is required.',
            'birthday.required' => 'Birthday is required.',
            'social_security_number.required' => 'Social security number is required.',
            'address.required' => 'Address is required.',
            'rent_or_own.required' => 'Please specify if you rent or own.',
            'monthly_housing_payment.required' => 'Monthly housing payment is required.',
            'monthly_housing_payment.numeric' => 'Monthly housing payment must be a number.',
            'residence_duration.required' => 'Residence duration is required.',
            'employer_name.required' => 'Employer name is required.',
            'job_title.required' => 'Job title is required.',
            'employment_duration.required' => 'Employment duration is required.',
            'gross_monthly_income.required' => 'Gross monthly income is required.',
            'gross_monthly_income.numeric' => 'Gross monthly income must be a number.',
            'work_phone_number.required' => 'Work phone number is required.',
            'work_address.required' => 'Work address is required.',
            'applicant_type.required' => 'Please specify if you are a primary applicant or cosigner.',
            'driver_license_front.required' => 'Driver license front image is required.',
            'driver_license_front.file' => 'Driver license front must be a file.',
            'driver_license_front.mimes' => 'Driver license front must be a JPEG, PNG, JPG, or PDF file.',
            'driver_license_front.max' => 'Driver license front file size must not exceed 2MB.',
            'driver_license_back.required' => 'Driver license back image is required.',
            'driver_license_back.file' => 'Driver license back must be a file.',
            'driver_license_back.mimes' => 'Driver license back must be a JPEG, PNG, JPG, or PDF file.',
            'driver_license_back.max' => 'Driver license back file size must not exceed 2MB.',
            'insurance_proof.required' => 'Insurance proof is required.',
            'insurance_proof.file' => 'Insurance proof must be a file.',
            'insurance_proof.mimes' => 'Insurance proof must be a JPEG, PNG, JPG, or PDF file.',
            'insurance_proof.max' => 'Insurance proof file size must not exceed 2MB.',
            'credit_card_information.required' => 'Credit card information is required.',
            'currently_working_with_nova_pro.required' => 'Please specify if you are currently working with Nova Pro.',
            'employer_address.required' => 'Employer address is required.',
            'employer_phone_number.required' => 'Employer phone number is required.',
            'signature.required' => 'Signature is required.',
            'signature.starts_with' => 'Please provide a valid signature.',
            'captcha.required' => 'Please enter the CAPTCHA code.',
            'captcha.captcha' => 'The CAPTCHA code is incorrect.',
        ];
    }
}
