
<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadBillRequest;
use App\Http\Requests\SubmitContractRequest;
use App\Services\AI\GeminiExtractionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ElectricityBillController extends Controller
{
    public function index()
    {
        return view('bills.upload');
    }

    public function submit(SubmitContractRequest $request)
    {
        $data = $request->validated();

        session()->forget([
            'bill_file_path',
            'bill_mime_type',
        ]);

        return view('bills.submitted', [
            'data' => $data,
        ]);
    }

    public function review()
    {
        return view('bills.review', [
            'data' => [],
            'filePath' => session('bill_file_path'),
            'mimeType' => session('bill_mime_type'),
        ]);
    }

    public function validateFields(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'full_name' => ['required', 'string', 'max:255'],
                'address' => ['required', 'string', 'max:255'],
                'postal_code' => ['required', 'string', 'max:20'],
                'city' => ['required', 'string', 'max:255'],
                'supply_number' => ['required', 'string', 'max:50'],
            ]
        );

        return response()->json([
            'valid' => !$validator->fails(),
            'errors' => $validator->errors(),
        ]);
    }

    public function upload(
        UploadBillRequest $request,
        GeminiExtractionService $gemini,
    ) {
        $path = null;

        try {
            $file = $request->file('bill');
            $path = $file->store('bills', 'local');

            if (!$path) {
                throw new \RuntimeException('Failed to store uploaded bill.');
            }

            $mimeType = $file->getMimeType();

            $result = $gemini->extract($path);

            session([
                'bill_file_path' => $path,
                'bill_mime_type' => $mimeType,
            ]);

            return view('bills.review', [
                'data' => $result['data'],
                'confidence' => $result['confidence'],
                'usage' => $result['usage'],
                'filePath' => $path,
                'mimeType' => $mimeType,
                'coordinates' => $result['coordinates'],
            ]);

        } catch (\Throwable $e) {
            report($e);

            if ($path) {
                Storage::disk('local')->delete($path);
            }

            return response()->view('bills.error', [], 503);
        }
    }

    public function preview(string $filename)
    {
        $path = 'bills/' . basename($filename);

        $storage = Storage::disk('local');

        if (!$storage->exists($path)) {
            abort(404);
        }

        $mimeType = $storage->mimeType($path);

        if (!in_array($mimeType, [
            'application/pdf',
            'image/jpeg',
            'image/png',
        ])) {
            abort(404);
        }

        $content = $storage->get($path);

        $response = response()->stream(
            function () use ($content) {
                Log::info('PHP headers at stream time', [
                    'headers' => headers_list(),
                ]);

                echo $content;
            },
            200,
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'no-store',
            ]
        );

        Log::info('Actual preview response headers', [
            'headers' => $response->headers->all(),
        ]);

        return $response;
    }
}
