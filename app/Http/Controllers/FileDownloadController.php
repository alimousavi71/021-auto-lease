<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    /**
     * Download files from private storage with security checks
     */
    public function downloadCreditApplicationFile(Request $request)
    {
        // Ensure user is authenticated
        if (! auth()->check()) {
            abort(401, 'Unauthorized access');
        }

        $user = auth()->user();

        try {
            $filePath = $request->get('path');

            // Validate the path to prevent directory traversal
            if (empty($filePath) || ! Storage::disk('private')->exists($filePath)) {
                abort(404, 'File not found');
            }

            // Additional security: ensure the file path is within expected directories
            $allowedDirectories = [
                'credit-applications/driver-licenses',
                'credit-applications/insurance',
                'credit-applications/signatures',
            ];

            $isAllowed = false;
            foreach ($allowedDirectories as $allowedDir) {
                if (str_starts_with($filePath, $allowedDir)) {
                    $isAllowed = true;
                    break;
                }
            }

            if (! $isAllowed) {
                Log::warning('Unauthorized file access attempt', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'file_path' => $filePath,
                    'ip' => $request->ip(),
                ]);
                abort(403, 'Access denied');
            }

            // Get file information
            $filename = basename($filePath);
            $mimeType = Storage::disk('private')->mimeType($filePath);

            // Get file contents
            $fileContents = Storage::disk('private')->get($filePath);

            // Log successful download for audit trail
            Log::info('File downloaded successfully', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'file_path' => $filePath,
                'filename' => $filename,
                'ip' => $request->ip(),
            ]);

            // Return file as download
            return response($fileContents, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'Content-Length' => Storage::disk('private')->size($filePath),
            ]);

        } catch (\Exception $e) {
            Log::error('File download failed', [
                'user_id' => $user->id ?? null,
                'user_email' => $user->email ?? null,
                'error' => $e->getMessage(),
                'path' => $filePath ?? 'null',
                'ip' => $request->ip(),
            ]);

            abort(404, 'File not found');
        }
    }

    /**
     * Get allowed directories for specific file types
     */
    private function getAllowedDirectories(string $type): array
    {
        return match ($type) {
            'credit-application' => [
                'credit-applications/driver-licenses',
                'credit-applications/insurance',
                'credit-applications/signatures',
            ],
            'car-images' => [
                'cars/images',
            ],
            // Add more file types as needed
            default => []
        };
    }
}
