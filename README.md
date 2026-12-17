# Laravel WhatsApp API

Send WhatsApp template messages from Laravel through the Meta WhatsApp Cloud API.

## Requirements

- PHP 8.4 or newer
- Laravel 13
- A Meta Business Account with WhatsApp Business API access
- Pre-approved WhatsApp message templates

## Installation

Install the package with Composer:

```bash
composer require sevenspan/laravel-whatsapp
```

Publish the config file (optional):

```bash
php artisan vendor:publish --provider="SevenSpan\WhatsApp\Providers\WhatsAppServiceProvider" --tag="whatsapp-config"
```

This creates `config/whatsapp.php`:

```php
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | WhatsApp API URI
    |--------------------------------------------------------------------------
    |
    | The Meta Graph API base URI, including the version.
    |
    */
    'api_uri' => env('WHATSAPP_API_URI', 'https://graph.facebook.com/v27.0/'),

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Business Account ID
    |--------------------------------------------------------------------------
    |
    | Your WhatsApp Business Account ID (waba_id).
    |
    */
    'whatsapp_business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Access Token
    |--------------------------------------------------------------------------
    |
    | The WhatsApp Business account access token.
    |
    */
    'access_token' => env('WHATSAPP_ACCESS_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Separator
    |--------------------------------------------------------------------------
    |
    | Splits a message string into template parameters.
    | Example: with WHATSAPP_SEPARATOR=, the message 'Hello,123' becomes 2 parameters.
    |
    */
    'separator' => env('WHATSAPP_SEPARATOR', '~'),

    /*
    |--------------------------------------------------------------------------
    | From Phone Number ID
    |--------------------------------------------------------------------------
    |
    | The ID of your registered WhatsApp phone number (not the number itself).
    | Get it with WhatsApp::getPhoneNumbers().
    |
    */
    'from_phone_number_id' => env('WHATSAPP_FROM_PHONE_NUMBER_ID', ''),

];
```

Add these keys to your `.env` file:

```env
WHATSAPP_API_URI=https://graph.facebook.com/v27.0/
WHATSAPP_BUSINESS_ACCOUNT_ID=your_waba_id
WHATSAPP_ACCESS_TOKEN=your_access_token
WHATSAPP_FROM_PHONE_NUMBER_ID=your_phone_number_id
WHATSAPP_SEPARATOR=~
```

| Key | Meaning |
|---|---|
| `WHATSAPP_API_URI` | Meta Graph API base URL, including the version |
| `WHATSAPP_BUSINESS_ACCOUNT_ID` | Your WhatsApp Business Account ID (WABA ID) |
| `WHATSAPP_ACCESS_TOKEN` | Your Meta access token |
| `WHATSAPP_FROM_PHONE_NUMBER_ID` | The **ID** of the number that sends messages (not the phone number itself) |
| `WHATSAPP_SEPARATOR` | Splits a message string into template values |

To create an access token, see the [Meta Cloud API get started guide](https://developers.facebook.com/documentation/business-messaging/whatsapp/get-started) (temporary test token). For a long-lived token for production, see the [Meta access tokens guide](https://developers.facebook.com/documentation/business-messaging/whatsapp/access-tokens) (system user token).

## Usage

### Get your phone numbers

Use this once to find your `WHATSAPP_FROM_PHONE_NUMBER_ID`.

```php
use SevenSpan\WhatsApp\Facades\WhatsApp;

$response = WhatsApp::getPhoneNumbers(); // uses the .env values

// Or pass the values at runtime:
$response = WhatsApp::getPhoneNumbers('111111111111111', 'your_access_token');
```

Response (`dd($response)`):

```php
array:2 [
  "data" => array:1 [
    0 => array:5 [
      "verified_name" => "Test"
      "code_verification_status" => "NOT_VERIFIED"
      "display_phone_number" => "+1 123-123-1234"
      "quality_rating" => "GREEN"
      "id" => "123456789012345"
    ]
  ]
  "paging" => array:1 [
    "cursors" => array:2 [
      "before" => "QVFIUlpVY3FxaW5ZAncElreTlWM0VqU0xIcUZADYTNac2ppUXpFeDEzbmNPMXVfYlZABSVJVaTZAmM0FDWWVYeEFlUW9BTHlSZAFBYbGUyZAVhXZAVBReDF1OENn"
      "after" => "QVFIUlpVY3FxaW5PZAncElreTlWM0VqU0xIcUZADYTNac2ppUXpFeDEzbmNPMXVfYlZABSVJVaTZAmM0FDWWVYeEFlUW9BTHlSZAFBYbGUyZAVhXZAVBReDF1OENn"
    ]
  ]
]
```

Copy `data[0].id` into `WHATSAPP_FROM_PHONE_NUMBER_ID`.

> **Note:** If you have more than one WhatsApp Business Account, pass its ID to `getPhoneNumbers()` each time. If you only have one, set `WHATSAPP_BUSINESS_ACCOUNT_ID` in your `.env` file and call `getPhoneNumbers()` without arguments.

```php
$numbersA = WhatsApp::getPhoneNumbers('111111111111111'); // business account A
$numbersB = WhatsApp::getPhoneNumbers('222222222222222'); // business account B
```

### Send a template message

```php
WhatsApp::sendTemplateMessage(
    string $to,                     // receiver number with country code, e.g. "919111111111"
    string $templateName,           // e.g. "hello_world"
    string $languageCode,           // e.g. "en_US"
    ?string $accessToken = null,       // null: uses WHATSAPP_ACCESS_TOKEN
    ?string $fromPhoneNumberId = null, // null: uses WHATSAPP_FROM_PHONE_NUMBER_ID
    array $components = [],         // advanced: Meta template components
    string $messages = '',          // simple: text values split by the separator
): array;
```

Example values for every argument:

```php
use SevenSpan\WhatsApp\Facades\WhatsApp;

$to = '919111111111';                  // Required. Receiver number with country code, no "+".
$templateName = 'hello_world';         // Required. Name of your approved template.
$languageCode = 'en_US';               // Required. Language code of your template.
$accessToken = '';                     // Optional. Empty uses WHATSAPP_ACCESS_TOKEN.
$fromPhoneNumberId = '123456789012345'; // Optional. Sender ID from getPhoneNumbers(). Empty uses WHATSAPP_FROM_PHONE_NUMBER_ID.

// Simple templates: put the values in order, split by the separator (default "~").
$messages = 'test~message';

// Advanced templates: build the components yourself (see "Advanced: components" below).
$components = [];

$response = WhatsApp::sendTemplateMessage($to, $templateName, $languageCode, $accessToken, $fromPhoneNumberId, $components, $messages);
```

> **Note:** Pass either `$messages` or `$components`, not both. If `$components` is set, `$messages` is ignored.

#### Simple: text values

Template:

```
The OTP to login into app is: {{1}}
Regards {{2}}
Thank you!
```

Code:

```php
$response = WhatsApp::sendTemplateMessage('919111111111', 'login_otp', 'en_US', messages: '1234~Nikunj');
```

Message received:

```
The OTP to login into app is: 1234
Regards Nikunj
Thank you!
```

Send the values in the same order as the template placeholders.

#### Advanced: components

Use components for media headers, currency, dates and buttons.
See the Meta [template fundamentals](https://developers.facebook.com/documentation/business-messaging/whatsapp/templates/overview) and [template components](https://developers.facebook.com/documentation/business-messaging/whatsapp/templates/components) guides.

```php
$components = [
    [
        'type' => 'header',
        'parameters' => [
            ['type' => 'image', 'image' => ['link' => 'https://example.com/banner.jpg']],
        ],
    ],
    [
        'type' => 'body',
        'parameters' => [
            ['type' => 'text', 'text' => 'TEXT_STRING'],
            ['type' => 'currency', 'currency' => ['fallback_value' => 'VALUE', 'code' => 'USD', 'amount_1000' => 100]],
            ['type' => 'date_time', 'date_time' => ['fallback_value' => 'MONTH DAY, YEAR']],
        ],
    ],
    [
        'type' => 'button',
        'sub_type' => 'quick_reply',
        'index' => '0',
        'parameters' => [
            ['type' => 'payload', 'payload' => 'PAYLOAD'],
        ],
    ],
];

$response = WhatsApp::sendTemplateMessage('919111111111', 'promo_image', 'en_US', components: $components);
```

#### Send from 2 or more numbers

Get each sender's ID with `getPhoneNumbers()`, then pass it as `$fromPhoneNumberId` (5th argument). If you leave it empty, the package uses `WHATSAPP_FROM_PHONE_NUMBER_ID`.

```php
// Sender 1: the default number from .env
WhatsApp::sendTemplateMessage('919111111111', 'hello_world', 'en_US');

// Sender 2: another number in the same business account
WhatsApp::sendTemplateMessage('919111111111', 'hello_world', 'en_US', fromPhoneNumberId: '987654321098765');

// Sender 3: a number in another business account, with that account's token
WhatsApp::sendTemplateMessage('919111111111', 'hello_world', 'en_US', 'EAAG_other_token', '555555555555555');
```

#### Response

A successful response includes a message ID that starts with `wamid.`:

```php
[
    'messaging_product' => 'whatsapp',
    'contacts' => [['input' => '919111111111', 'wa_id' => '919111111111']],
    'messages' => [['id' => 'wamid.HBgMOTE3ODc4OTE4MDXSDQIAERgSOUIwQzlGREQ5NUZBQjQ1OTkzAA==']],
]
```

### Error handling

Both methods throw an exception when something goes wrong.

| Exception | When |
|---|---|
| `SevenSpan\WhatsApp\Exceptions\CustomException` | The access token, phone number ID or business account ID is missing |
| `SevenSpan\WhatsApp\Exceptions\InvalidArgumentException` | Meta returns an error, for example an invalid token or an unknown template. The exception code is the HTTP status |

```php
use SevenSpan\WhatsApp\Exceptions\InvalidArgumentException;

try {
    WhatsApp::sendTemplateMessage('919111111111', 'hello_world', 'en_US');
} catch (InvalidArgumentException $e) {
    logger()->error('WhatsApp error', ['message' => $e->getMessage(), 'status' => $e->getCode()]);
}
```

If you don't catch them, Laravel returns `{"message": "..."}` as JSON with the same status code.

## Upgrading from v1

| v1 | v2 |
|---|---|
| PHP 7.2 – 8.2, any Laravel | PHP 8.4+, Laravel 13 |
| Graph API `v14.0` | Graph API `v27.0` |
| `config/whatsApp.php`, `config('whatsApp.x')` | `config/whatsapp.php`, `config('whatsapp.x')` |
| `ACCESS_TOKEN`, `FROM_PHONE_NUMBER_ID`, `SEPARATOR` | `WHATSAPP_ACCESS_TOKEN`, `WHATSAPP_FROM_PHONE_NUMBER_ID`, `WHATSAPP_SEPARATOR` |
| `--tag="config"` | `--tag="whatsapp-config"` (old tag still works) |
| `sendTemplateMessage()` returned Meta's error array | Throws `InvalidArgumentException` |
| Named argument `WhatsAppBusinessAccountId:` | `whatsAppBusinessAccountId:` |
| `InvalidConfig` exception | Removed |

If you published the old config file, rename `config/whatsApp.php` to `config/whatsapp.php`.

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG](CHANGELOG.md) for what has changed recently.

## Credits

- [Nikunj Gadhiya](https://github.com/nikunj320)
- [Hemratna Bhimani](https://github.com/hemratna)

## License

The MIT License (MIT). See the [License File](LICENSE.md) for more information.
