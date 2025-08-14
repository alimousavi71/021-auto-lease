<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFreeQuoteRequestRequest extends FormRequest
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
            'email' => 'required|email|unique:free_quote_requests,email',
            'phone_number' => 'required|string|max:20',
            'zip_code' => 'required|string|max:10|regex:/^\d{5}(-\d{4})?$/',
            'know_vehicle' => 'required|boolean',
            'credit_score' => 'required|string|in:Excellent (720+),Good (690-719),Fair (630-689),Poor (300-629),I don\'t know',
            'working_with_021_auto_leasing' => 'required|boolean',
            'purchase_timeframe' => 'required|string|in:As soon as possible,Within 30 days,Within 60 days,Within 90 days,More than 90 days',
            'trading_current_vehicle' => 'required|boolean',
            'additional_information' => 'nullable|string|max:65535',
            'car_id' => 'nullable|exists:cars,id',
            'captcha' => 'required|captcha',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'first_name.max' => 'First name cannot exceed 255 characters.',
            'last_name.required' => 'Last name is required.',
            'last_name.max' => 'Last name cannot exceed 255 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email has already been used for a free quote request.',
            'phone_number.required' => 'Phone number is required.',
            'phone_number.max' => 'Phone number cannot exceed 20 characters.',
            'zip_code.required' => 'Zip code is required.',
            'zip_code.max' => 'Zip code cannot exceed 10 characters.',
            'zip_code.regex' => 'Please enter a valid zip code (e.g., 12345 or 12345-6789).',
            'know_vehicle.required' => 'Please specify if you know which vehicle you want.',
            'know_vehicle.boolean' => 'Please select a valid option for vehicle knowledge.',
            'credit_score.required' => 'Please select your credit score range.',
            'credit_score.in' => 'Please select a valid credit score range.',
            'working_with_021_auto_leasing.required' => 'Please specify if you are currently working with 021 Auto Leasing.',
            'working_with_021_auto_leasing.boolean' => 'Please select a valid option for 021 Auto Leasing relationship.',
            'purchase_timeframe.required' => 'Please select your purchase timeframe.',
            'purchase_timeframe.in' => 'Please select a valid purchase timeframe.',
            'trading_current_vehicle.required' => 'Please specify if you are trading in your current vehicle.',
            'trading_current_vehicle.boolean' => 'Please select a valid option for vehicle trade-in.',
            'additional_information.max' => 'Additional information cannot exceed 65,535 characters.',
            'car_id.exists' => 'Please select a valid vehicle.',
            'captcha.required' => 'Please enter the CAPTCHA code.',
            'captcha.captcha' => 'The CAPTCHA code is incorrect.',
        ];
    }
}
