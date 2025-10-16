<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\GoogleTtsService;

class TtsServiceTest extends TestCase
{
    public function test_synthesize_creates_audio_file()
    {
        $service = new GoogleTtsService();
        $path = $service->synthesize('Hello', 'en');
        $this->assertFileExists(base_path($path));
    }
}