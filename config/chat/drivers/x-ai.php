<?php

return [
    'driver_class' => \LLMSpeak\xAI\Drivers\Interaction\xAICompletionsDriver::class,
    'config' => [
        'endpoint_uri' => env('XAI_CHAT_URI', '/v1/chat/completions'),
        'api_key' => env('XAI_API_KEY', null),
    ]
];
