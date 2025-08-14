<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCreditApplicationRequest;
use App\Models\CreditApplication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CreditApplicationController extends Controller
{
    public function index()
    {
        return view('site.credit-application');
    }

    public function store(StoreCreditApplicationRequest $request)
    {
        $uploadedFiles = [];

        try {
            $uploadedFiles = $this->uploadDocuments($request);
            $signaturePath = $this->processSignature($request->signature);
            $uploadedFiles['signature'] = $signaturePath;
            $this->createCreditApplication($request, $uploadedFiles);

            return redirect()->back()
                ->with('success', 'Credit application submitted successfully! We will contact you soon.');

        } catch (\Exception $e) {
            $this->handleError($e, $request, $uploadedFiles);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Sorry, there was an error processing your credit application. Please try again or contact support if the problem persists.');
        }
    }

    private function uploadDocuments(StoreCreditApplicationRequest $request): array
    {
        return [
            'driver_license_front' => $request->file('driver_license_front')
                ->store('credit-applications/driver-licenses', 'private'),
            'driver_license_back' => $request->file('driver_license_back')
                ->store('credit-applications/driver-licenses', 'private'),
            'insurance_proof' => $request->file('insurance_proof')
                ->store('credit-applications/insurance', 'private'),
        ];
    }

    private function processSignature(string $signatureData): string
    {
        $signatureFileName = 'signature_' . time() . '_' . uniqid() . '.png';
        $signaturePath = 'credit-applications/signatures/' . $signatureFileName;

        $base64Data = substr($signatureData, strpos($signatureData, ',') + 1);
        $signatureImage = base64_decode($base64Data);

        Storage::disk('private')->put($signaturePath, $signatureImage);

        return $signaturePath;
    }

    private function createCreditApplication(StoreCreditApplicationRequest $request, array $uploadedFiles): void
    {
        CreditApplication::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'birthday' => $request->birthday,
            'social_security_number' => $request->social_security_number,
            'address' => $request->address,
            'rent_or_own' => $request->rent_or_own,
            'monthly_housing_payment' => $request->monthly_housing_payment,
            'residence_duration' => $request->residence_duration,
            'employer_name' => $request->employer_name,
            'job_title' => $request->job_title,
            'employment_duration' => $request->employment_duration,
            'gross_monthly_income' => $request->gross_monthly_income,
            'work_phone_number' => $request->work_phone_number,
            'work_address' => $request->work_address,
            'additional_income' => $request->additional_income,
            'applicant_type' => $request->applicant_type,
            'driver_license_front' => $uploadedFiles['driver_license_front'],
            'driver_license_back' => $uploadedFiles['driver_license_back'],
            'insurance_proof' => $uploadedFiles['insurance_proof'],
            'credit_card_information' => $request->credit_card_information,
            'currently_working_with_nova_pro' => $request->currently_working_with_nova_pro,
            'employer_address' => $request->employer_address,
            'employer_phone_number' => $request->employer_phone_number,
            'signature' => $uploadedFiles['signature'],
        ]);
    }

    private function handleError(\Exception $e, StoreCreditApplicationRequest $request, array $uploadedFiles): void
    {
        Log::error('Credit application submission failed', [
            'user_email' => $request->email,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        $this->cleanupUploadedFiles($uploadedFiles);
    }

    private function cleanupUploadedFiles(array $uploadedFiles): void
    {
        foreach ($uploadedFiles as $filePath) {
            if (is_string($filePath) && Storage::disk('private')->exists($filePath)) {
                Storage::disk('private')->delete($filePath);
            }
        }
    }
}
