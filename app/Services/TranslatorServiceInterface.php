<?php
namespace App\Services;

interface TranslatorServiceInterface
{
    /**
     * Translate text to a target language.
     * @param string $text
     * @param string $targetLang
     * @param string $sourceLang
     * @return string
     */
    public function translate(string $text, string $targetLang, string $sourceLang = 'en'): string;
}