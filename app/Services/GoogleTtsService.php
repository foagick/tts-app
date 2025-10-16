<?php
namespace App\Services;

use Google\Cloud\TextToSpeech\V1\TextToSpeechClient;
use Google\Cloud\TextToSpeech\V1\AudioConfig;
use Google\Cloud\TextToSpeech\V1\SynthesisInput;
use Google\Cloud\TextToSpeech\V1\VoiceSelectionParams;
use Google\Cloud\TextToSpeech\V1\AudioEncoding;

class GoogleTtsService implements TtsServiceInterface
{
    protected $client;

    public function __construct()
    {
        $credentialsPath = env('GOOGLE_TTS_KEY_JSON_PATH');
        // If env var is base64 json, write to a temp file
        if ($credentialsPath && str_starts_with($credentialsPath, '{')) {
            $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'gcloud_key_' . uniqid() . '.json';
            file_put_contents($tmp, $credentialsPath);
            putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $tmp);
        } elseif ($credentialsPath) {
            putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);
        }

        $this->client = new TextToSpeechClient();
    }

    public function synthesize(string $text, string $lang, array $voiceOptions = []): string
    {
        $input = new SynthesisInput();
        $input->setText($text);

        $voice = new VoiceSelectionParams();
        $voice->setLanguageCode($lang);
        if (!empty($voiceOptions['voice'])) {
            $voice->setName($voiceOptions['voice']);
        }

        $audioConfig = new AudioConfig();
        $audioConfig->setAudioEncoding(AudioEncoding::MP3);

        $response = $this->client->synthesizeSpeech($input, $voice, $audioConfig);
        $audioContent = $response->getAudioContent();

        $dir = storage_path('app/public/tts');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $filename = 'tts_' . uniqid() . '.mp3';
        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($path, $audioContent);

        return 'storage/tts/' . $filename;
    }
}