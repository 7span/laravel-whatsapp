<?php

declare(strict_types=1);

namespace SevenSpan\WhatsApp\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SevenSpan\WhatsApp\Providers\WhatsAppServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [WhatsAppServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['WhatsApp' => \SevenSpan\WhatsApp\Facades\WhatsApp::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('whatsapp.access_token', 'test-token');
        $app['config']->set('whatsapp.from_phone_number_id', '123456');
        $app['config']->set('whatsapp.whatsapp_business_account_id', '987654');
    }
}
