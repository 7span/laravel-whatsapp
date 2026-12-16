<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use SevenSpan\WhatsApp\Exceptions\CustomException;
use SevenSpan\WhatsApp\Exceptions\InvalidArgumentException;
use SevenSpan\WhatsApp\Facades\WhatsApp;
use SevenSpan\WhatsApp\WhatsAppInterface;

it('merges the config under the lowercase whatsapp key with v27.0', function () {
    expect(config('whatsapp.api_uri'))->toBe('https://graph.facebook.com/v27.0/')
        ->and(config('whatsapp.separator'))->toBe('~')
        ->and(config('whatsApp'))->toBeNull();
});

it('reads the same env names as v1', function () {
    putenv('ACCESS_TOKEN=v1-token');
    putenv('FROM_PHONE_NUMBER_ID=v1-phone');
    putenv('SEPARATOR=,');

    $config = require __DIR__ . '/../config/whatsapp.php';

    putenv('ACCESS_TOKEN');
    putenv('FROM_PHONE_NUMBER_ID');
    putenv('SEPARATOR');

    expect($config['access_token'])->toBe('v1-token')
        ->and($config['from_phone_number_id'])->toBe('v1-phone')
        ->and($config['separator'])->toBe(',');
});

it('ignores WHATSAPP_ prefixed names for the token', function () {
    putenv('WHATSAPP_ACCESS_TOKEN=prefixed-token');

    $config = require __DIR__ . '/../config/whatsapp.php';

    putenv('WHATSAPP_ACCESS_TOKEN');

    expect($config['access_token'])->toBe('');
});

it('publishes the config with the old v1 tag and the new tag', function () {
    $source = realpath(__DIR__ . '/../config/whatsapp.php');

    foreach (['config', 'whatsapp-config'] as $tag) {
        $paths = array_map('realpath', array_keys(\Illuminate\Support\ServiceProvider::pathsToPublish(null, $tag)));
        expect($paths)->toContain($source);
    }
});

it('resolves the same instance from the interface and the old WhatsApp key', function () {
    expect(app('WhatsApp'))->toBe(app(WhatsAppInterface::class));
});

it('sends a template message with a bearer token', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);

    $result = WhatsApp::sendTemplateMessage('919999999999', 'order_update', 'en_US', messages: 'John~Order123');

    expect($result['messages'][0]['id'])->toBe('wamid.1');

    Http::assertSent(fn (Request $request) => $request->method() === 'POST'
        && $request->url() === 'https://graph.facebook.com/v27.0/123456/messages'
        && $request->hasHeader('Authorization', 'Bearer test-token')
        && $request['to'] === '919999999999'
        && $request['template']['name'] === 'order_update'
        && $request['template']['components'][0]['parameters'] === [
            ['type' => 'text', 'text' => 'John'],
            ['type' => 'text', 'text' => 'Order123'],
        ]);
});

it('sends custom components as given', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.2']]])]);

    $components = [
        ['type' => 'header', 'parameters' => [['type' => 'image', 'image' => ['link' => 'https://example.com/a.jpg']]]],
    ];

    WhatsApp::sendTemplateMessage('919999999999', 'promo', 'en_US', components: $components, messages: 'ignored');

    Http::assertSent(fn (Request $request) => $request['template']['components'] === $components);
});

it('uses the access token and phone number id passed at runtime', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.3']]])]);

    WhatsApp::sendTemplateMessage('919999999999', 'hello_world', 'en_US', 'runtime-token', '555');

    Http::assertSent(fn (Request $request) => $request->url() === 'https://graph.facebook.com/v27.0/555/messages'
        && $request->hasHeader('Authorization', 'Bearer runtime-token'));
});

it('throws when sending fails instead of returning the error silently', function () {
    Http::fake(['graph.facebook.com/*' => Http::response([
        'error' => ['message' => '(#132001) Template name does not exist in the translation', 'code' => 132001],
    ], 404)]);

    WhatsApp::sendTemplateMessage('919999999999', 'missing', 'en_US');
})->throws(InvalidArgumentException::class, '(#132001) Template name does not exist in the translation');

it('throws when no access token is configured', function () {
    config(['whatsapp.access_token' => '']);

    WhatsApp::sendTemplateMessage('919999999999', 'hello_world', 'en_US');
})->throws(CustomException::class, 'Access token not found.');

it('throws when no phone number id is configured', function () {
    config(['whatsapp.from_phone_number_id' => '']);

    WhatsApp::sendTemplateMessage('919999999999', 'hello_world', 'en_US');
})->throws(CustomException::class, 'From Phone Number Id not found.');

it('gets phone numbers without putting the token in the URL', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['data' => [['id' => '123456', 'display_phone_number' => '+1 555']]])]);

    $result = WhatsApp::getPhoneNumbers();

    expect($result['data'][0]['id'])->toBe('123456');

    Http::assertSent(fn (Request $request) => $request->method() === 'GET'
        && $request->url() === 'https://graph.facebook.com/v27.0/987654/phone_numbers'
        && ! str_contains($request->url(), 'access_token')
        && $request->hasHeader('Authorization', 'Bearer test-token'));
});

it('throws when getting phone numbers fails', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['error' => ['message' => 'Invalid OAuth access token']], 401)]);

    WhatsApp::getPhoneNumbers();
})->throws(InvalidArgumentException::class, 'Invalid OAuth access token');

it('throws when no business account id is configured', function () {
    config(['whatsapp.whatsapp_business_account_id' => '']);

    WhatsApp::getPhoneNumbers();
})->throws(CustomException::class, 'WhatsApp Business Account Id not found.');

it('renders package exceptions as JSON with the HTTP status', function () {
    $response = (new InvalidArgumentException('Invalid OAuth access token', 401))->render();

    expect($response->getStatusCode())->toBe(401)
        ->and($response->getData(true))->toBe(['message' => 'Invalid OAuth access token']);
});
