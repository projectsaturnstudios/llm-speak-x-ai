<?php

return [
    'driver_class' => \LLMSpeak\xAI\Drivers\Interaction\xAITokenizationDriver::class,
    'config' => [
        'endpoint_uri' => env('XAI_TOKEN_URI', '/v1/tokenize-text'),
        'api_key' => env('XAI_API_KEY', null),
    ]
];
