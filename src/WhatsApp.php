<?php

declare(strict_types=1);

namespace SevenSpan\WhatsApp;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use SevenSpan\WhatsApp\Exceptions\CustomException;
use SevenSpan\WhatsApp\Exceptions\InvalidArgumentException;

class WhatsApp implements WhatsAppInterface
{
    public function sendTemplateMessage(
        string $to,
        string $templateName,
        string $languageCode,
        ?string $accessToken = null,
        ?string $fromPhoneNumberId = null,
        array $components = [],
        string $messages = '',
    ): array {
        $accessToken = $accessToken ?: (string) config('whatsapp.access_token');
        $fromPhoneNumberId = $fromPhoneNumberId ?: (string) config('whatsapp.from_phone_number_id');

        if ($accessToken === '') {
            throw new CustomException('Access token not found.');
        }

        if ($fromPhoneNumberId === '') {
            throw new CustomException('From Phone Number Id not found.');
        }

        $response = $this->client($accessToken)->post(
            "{$fromPhoneNumberId}/messages",
            $this->createBody($to, $templateName, $languageCode, $components, $messages),
        );

        return $this->handle($response);
    }

    public function getPhoneNumbers(string $whatsAppBusinessAccountId = '', string $accessToken = ''): array
    {
        $whatsAppBusinessAccountId = $whatsAppBusinessAccountId ?: (string) config('whatsapp.whatsapp_business_account_id');
        $accessToken = $accessToken ?: (string) config('whatsapp.access_token');

        if ($accessToken === '') {
            throw new CustomException('Access token not found.');
        }

        if ($whatsAppBusinessAccountId === '') {
            throw new CustomException('WhatsApp Business Account Id not found.');
        }

        $response = $this->client($accessToken)->get("{$whatsAppBusinessAccountId}/phone_numbers");

        return $this->handle($response);
    }

    public function createBody(
        string $to,
        string $templateName,
        string $languageCode,
        array $components = [],
        string $messages = '',
    ): array {
        return [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $languageCode],
                'components' => $components ?: [
                    ['type' => 'body', 'parameters' => $this->formatParameters($messages)],
                ],
            ],
        ];
    }

    private function client(string $accessToken): PendingRequest
    {
        return Http::baseUrl((string) config('whatsapp.api_uri'))
            ->withToken($accessToken)
            ->acceptJson();
    }

    private function handle(Response $response): array
    {
        if ($response->failed()) {
            throw new InvalidArgumentException(
                (string) $response->json('error.message', 'WhatsApp API request failed.'),
                $response->status(),
            );
        }

        return $response->json() ?? [];
    }

    private function formatParameters(string $messages): array
    {
        if ($messages === '') {
            return [];
        }

        $separator = (string) config('whatsapp.separator', '~') ?: '~';

        return array_map(
            fn (string $text): array => ['type' => 'text', 'text' => $text],
            explode($separator, $messages),
        );
    }
}
