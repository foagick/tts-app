<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\GoogleTranslatorService;

class TranslatorServiceTest extends TestCase
{
    public function test_translate_returns_expected_stub()
    {
        $service = new GoogleTranslatorService();
        $result = $service->translate('Hello', 'es');
        $this->assertStringContainsString('[es]', $result);
    }
}