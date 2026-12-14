<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadBillRequest;
use Illuminate\Http\Request;
use App\Services\AI\GeminiExtractionService;
use App\Http\Requests\SubmitContractRequest;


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
    $validator = \Illuminate\Support\Facades\Validator::make(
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
            \Illuminate\Support\Facades\Storage::disk('local')->delete($path);
        }

        return response()->view('bills.error', [], 503);
    }
}

public function preview(string $filename)
{
    $path = 'bills/' . basename($filename);

    $storage = \Illuminate\Support\Facades\Storage::disk('local');

    if (!$storage->exists($path)) {
        abort(404);
    }

    $mimeType = $storage->mimeType($path);

    if (!in_array($mimeType, ['application/pdf', 'image/jpeg', 'image/png'])) {
        abort(404);
    }

   \Illuminate\Support\Facades\Log::info('Preview response debug', [
        'mimeType' => $mimeType,
        'contentType' => $mimeType,
        'path' => $path,
    ]);

    \Illuminate\Support\Facades\Log::info('Preview MIME check', [
    'mime' => $mimeType,
    'response_content_type' => response()->stream(
        fn () => null,
        200,
        ['Content-Type' => $mimeType]
    )->headers->get('Content-Type'),
]);

$content = $storage->get($path);

\Illuminate\Support\Facades\Log::info('Stored image signature', [
    'first_bytes' => bin2hex(substr($content, 0, 16)),
    'size' => strlen($content),
]);

    $response = response()->stream(
    function () use ($storage, $path) {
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

\Illuminate\Support\Facades\Log::info('Actual preview response headers', [
    'headers' => $response->headers->all(),
]);

return $response;
}
}
