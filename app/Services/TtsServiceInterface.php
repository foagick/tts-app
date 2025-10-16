<?php
namespace App\Services;

interface TtsServiceInterface
{
    /**
     * Synthesize speech from text and return the audio file path.
     * @param string $text
     * @param string $lang
     * @param array $voiceOptions
     * @return string Path to generated audio file
     */
    public function synthesize(string $text, string $lang, array $voiceOptions = []): string;
}