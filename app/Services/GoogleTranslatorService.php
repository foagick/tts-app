<?php
namespace App\Services;

use GuzzleHttp\Client;

class GoogleTranslatorService implements TranslatorServiceInterface
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('TRANSLATE_API_KEY');
    }

    public function translate(string $text, string $targetLang, string $sourceLang = 'en'): string
    {
        // Stub: Replace with real Google Translate API call
        // For now, just return the original text with a note
        return "[{$targetLang}] " . $text;
    }
}