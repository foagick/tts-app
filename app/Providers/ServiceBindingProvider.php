<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\TranslatorServiceInterface;
use App\Services\GoogleTranslatorService;
use App\Services\TtsServiceInterface;
use App\Services\GoogleTtsService;

class ServiceBindingProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(TranslatorServiceInterface::class, GoogleTranslatorService::class);
        $this->app->bind(TtsServiceInterface::class, GoogleTtsService::class);
    }
}