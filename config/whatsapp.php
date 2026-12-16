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
