<?php

declare(strict_types=1);

namespace SevenSpan\WhatsApp\Providers;

use Illuminate\Support\ServiceProvider;
use SevenSpan\WhatsApp\WhatsApp;
use SevenSpan\WhatsApp\WhatsAppInterface;

class WhatsAppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/whatsapp.php', 'whatsapp');

        $this->app->singleton(WhatsAppInterface::class, WhatsApp::class);
        $this->app->alias(WhatsAppInterface::class, 'WhatsApp');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/whatsapp.php' => config_path('whatsapp.php'),
            ], ['whatsapp-config', 'config']);
        }
    }
}
