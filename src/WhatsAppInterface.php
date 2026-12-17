<?php

declare(strict_types=1);

namespace SevenSpan\WhatsApp;

interface WhatsAppInterface
{
    public function getPhoneNumbers(string $whatsAppBusinessAccountId = '', string $accessToken = ''): array;

    public function sendTemplateMessage(
        string $to,
        string $templateName,
        string $languageCode,
        ?string $accessToken = null,
        ?string $fromPhoneNumberId = null,
        array $components = [],
        string $messages = '',
    ): array;
}
