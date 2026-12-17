<?php

declare(strict_types=1);

namespace SevenSpan\WhatsApp\Facades;

use Illuminate\Support\Facades\Facade;
use SevenSpan\WhatsApp\WhatsAppInterface;

/**
 * @method static array sendTemplateMessage(
 *     string $to,
 *     string $templateName,
 *     string $languageCode,
 *     ?string $accessToken = null,
 *     ?string $fromPhoneNumberId = null,
 *     array $components = [],
 *     string $messages = '',
 * )
 *
 * @method static array getPhoneNumbers(
 *     string $whatsAppBusinessAccountId = '',
 *     string $accessToken = '',
 * )
 *
 * @see \SevenSpan\WhatsApp\WhatsApp
 */
class WhatsApp extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WhatsAppInterface::class;
    }
}
