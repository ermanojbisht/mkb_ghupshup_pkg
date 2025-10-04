<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Gupshup Driver
    |--------------------------------------------------------------------------
    |
    | This setting controls the driver used for sending messages. 
    | `gupshup`: Sends messages via the Gupshup API.
    | `log`: Writes the message content to the Laravel log file for testing.
    |
    */
    'driver' => env('GUPSHUP_DRIVER', 'gupshup'),

    /*
    |--------------------------------------------------------------------------
    | Notification Channel Name
    |--------------------------------------------------------------------------
    |
    | This is the name that will be used to register the notification channel.
    | You can set this to 'whatsapp' for backward compatibility with an
    | existing application.
    |
    */
    'channel_name' => env('GUPSHUP_CHANNEL_NAME', 'gupshup'),

    /*
    |--------------------------------------------------------------------------
    | Logging Channel
    |--------------------------------------------------------------------------
    |
    | When the driver is set to 'log', messages will be sent to this channel.
    | If set to null, it will use the default log channel.
    |
    */
    'log_channel' => env('GUPSHUP_LOG_CHANNEL', null),

    /*
    |--------------------------------------------------------------------------
    | Gupshup API Credentials
    |--------------------------------------------------------------------------
    |
    | These are the credentials for your Gupshup account.
    |
    */
    'base_url' => env('GUPSHUP_BASE_URL', 'https://media.smsgupshup.com/GatewayAPI/rest'),
    'userid'   => env('GUPSHUP_USERID'),
    'password' => env('GUPSHUP_PASSWORD'),
];
