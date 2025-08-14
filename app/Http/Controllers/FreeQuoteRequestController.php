<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFreeQuoteRequestRequest;
use App\Models\FreeQuoteRequest;
use Illuminate\Support\Facades\Log;

class FreeQuoteRequestController extends Controller
{
    public function index()
    {
        return view('site.free-quote-request');
    }

    public function store(StoreFreeQuoteRequestRequest $request)
    {
        try {
            $validatedData = $request->validated();

            FreeQuoteRequest::create($validatedData);

            return redirect()->back()
                ->with('success', 'Free quote request submitted successfully! We will contact you soon.');

        } catch (\Exception $e) {
            Log::error('Free quote request submission failed', [
                'user_email' => $request->email ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Sorry, there was an error processing your free quote request. Please try again or contact support if the problem persists.');
        }
    }
}
