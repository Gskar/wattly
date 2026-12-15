<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiExtractionService
{
    public function extract(string $filePath): array
    {
        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model');

        $file = Storage::disk('local')->get($filePath);
        $mimeType = Storage::disk('local')->mimeType($filePath);

        $base64 = base64_encode($file);

        $prompt = <<<'PROMPT'
Analyze this Greek electricity bill and extract the following information:

1. full_name: Full name of the account holder.
2. address: Street name and street number of the electricity supply.
3. postal_code: Postal code.
4. city: City or area.
5. supply_number: Electricity supply number (Αριθμός Παροχής).

CRITICAL INSTRUCTIONS FOR SUPPLY NUMBER:
- Look specifically for the label "Αριθμός Παροχής" or the phrase "με αριθμό παροχής".
- Extract only the number explicitly associated with this label.
- Do NOT extract the Α/Α Λογαριασμού (bill serial number).
- Do NOT extract the contract number, partner code, document number, meter number, or payment code.
- The supply number may appear vertically along the page margins.
- Read rotated text as well as horizontal text.
- Preserve all digits, spaces, and hyphens exactly as printed.
- If you cannot clearly identify the number associated with "Αριθμός Παροχής", return null.

SUPPLY NUMBER EVIDENCE:
- Return supply_number_evidence containing the exact text visible in the document around the supply number.
- The evidence must include the label "Αριθμός Παροχής" or the phrase "με αριθμό παροχής".
- Include the number exactly as printed next to that label.
- Do not create or paraphrase evidence.
- If the label and number cannot be clearly associated, return an empty string.

For each field, also provide a confidence level:
- high: The value is clearly visible and unambiguous.
- medium: The value is readable but has some uncertainty.
- low: The value is unclear, partially unreadable, or uncertain.

Important instructions:
- Identify the account holder, not the electricity provider.
- Identify the electricity supply address, not the correspondence address.
- Do not confuse the supply number with the meter number or payment code.
- Preserve all digits of the supply number exactly.
- Do not invent missing information.
- Return null for fields that cannot be identified.
- All extracted values must be strings or null.
- Confidence must be high, medium, or low.
- If a field is null, its confidence must be low.
- Evaluate confidence separately for each field.
PROMPT;

        $startTime = hrtime(true);

        $response = $this->sendRequest(
            $apiKey,
            $model,
            $prompt,
            $mimeType,
            $base64,
            $this->extractionSchema()
        );

        $result = $response->json();

        $text = $result['candidates'][0]['content']['parts'][0]['text']
            ?? null;

        if (!$text) {
            throw new RuntimeException(
                'Gemini returned an empty extraction response.'
            );
        }

        $parsed = json_decode($text, true);

        if (!is_array($parsed)) {
            throw new RuntimeException(
                'Invalid JSON returned by Gemini extraction.'
            );
        }

        $fields = [
            'full_name',
            'address',
            'postal_code',
            'city',
            'supply_number',
        ];

        $data = [];
        $confidence = [];

        foreach ($fields as $field) {
            $value = $parsed[$field] ?? null;

            $data[$field] = $value;

            $level = $parsed['confidence'][$field] ?? 'low';

            $confidence[$field] = in_array(
                $level,
                ['high', 'medium', 'low'],
                true
            ) ? $level : 'low';

            if ($value === null || $value === '') {
                $confidence[$field] = 'low';
            }
        }

        $responseTime = (hrtime(true) - $startTime) / 1_000_000;

        $inputTokens = $result['usageMetadata']['promptTokenCount'] ?? 0;
        $outputTokens = $result['usageMetadata']['candidatesTokenCount'] ?? 0;

        Log::info('Gemini extraction usage', [
            'model' => $model,
            'response_time_ms' => round($responseTime, 2),
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
        ]);

        return [
            'data' => $data,
            'confidence' => $confidence,
            'usage' => [
                'response_time_ms' => round($responseTime, 2),
                'input_tokens' => $inputTokens,
                'output_tokens' => $outputTokens,
            ],
        ];
    }

    private function sendRequest(
        string $apiKey,
        string $model,
        string $prompt,
        string $mimeType,
        string $base64,
        array $schema
    ) {
        $response = Http::timeout(120)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                                [
                                    'inline_data' => [
                                        'mime_type' => $mimeType,
                                        'data' => $base64,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                        'response_schema' => $schema,
                    ],
                ]
            );

        if ($response->failed()) {
            Log::error('Gemini API request failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            throw new RuntimeException(
                'Gemini API error: ' . $response->body()
            );
        }

        return $response;
    }

    private function extractionSchema(): array
    {
        return [
            'type' => 'OBJECT',
            'properties' => [
                'full_name' => [
                    'type' => 'STRING',
                    'nullable' => true,
                ],
                'address' => [
                    'type' => 'STRING',
                    'nullable' => true,
                ],
                'postal_code' => [
                    'type' => 'STRING',
                    'nullable' => true,
                ],
                'city' => [
                    'type' => 'STRING',
                    'nullable' => true,
                ],
                'supply_number' => [
                    'type' => 'STRING',
                    'nullable' => true,
                ],
                'supply_number_evidence' => [
                    'type' => 'STRING',
                ],
                'confidence' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'full_name' => [
                            'type' => 'STRING',
                            'enum' => ['high', 'medium', 'low'],
                        ],
                        'address' => [
                            'type' => 'STRING',
                            'enum' => ['high', 'medium', 'low'],
                        ],
                        'postal_code' => [
                            'type' => 'STRING',
                            'enum' => ['high', 'medium', 'low'],
                        ],
                        'city' => [
                            'type' => 'STRING',
                            'enum' => ['high', 'medium', 'low'],
                        ],
                        'supply_number' => [
                            'type' => 'STRING',
                            'enum' => ['high', 'medium', 'low'],
                        ],
                    ],
                    'required' => [
                        'full_name',
                        'address',
                        'postal_code',
                        'city',
                        'supply_number',
                    ],
                ],
            ],
            'required' => [
                'full_name',
                'address',
                'postal_code',
                'city',
                'supply_number',
                'supply_number_evidence',
                'confidence',
            ],
        ];
    }
}
