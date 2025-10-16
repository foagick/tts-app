<?php
namespace App\Services;

use GuzzleHttp\Client;

class GoogleTtsService implements TtsServiceInterface
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('GOOGLE_TTS_KEY_JSON_PATH');
    }

    public function synthesize(string $text, string $lang, array $voiceOptions = []): string
    {
        // Stub: Replace with real Google TTS API call
        // For now, create a dummy file in storage/app/public/tts
        $dir = storage_path('app/public/tts');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $filename = 'tts_' . uniqid() . '.mp3';
        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        // Write a short silent mp3 file as a placeholder
        file_put_contents($path, base64_decode('SUQzAwAAAAAAFlRFTkMAAAABAAgAZGF0YQAAAAA='));
        return 'storage/tts/' . $filename;
    }
}