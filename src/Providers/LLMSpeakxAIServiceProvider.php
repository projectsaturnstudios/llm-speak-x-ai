<?php

namespace LLMSpeak\xAI\Providers;

use LLMSpeak\Core\Support\Facades\AITokenizer;
use LLMSpeak\Core\Support\Facades\AICompletions;
use LLMSpeak\xAI\Drivers\Interaction\xAICompletionsDriver;
use LLMSpeak\xAI\Drivers\Interaction\xAITokenizationDriver;
use ProjectSaturnStudios\LaravelDesignPatterns\Providers\BaseServiceProvider;

class LLMSpeakxAIServiceProvider extends BaseServiceProvider
{
    protected array $config = [
        'text-tokenization.drivers.x-ai' => __DIR__ . '/../../config/tokenization/drivers/x-ai.php',
        'chat-completions.drivers.x-ai' => __DIR__ . '/../../config/chat/drivers/x-ai.php',
    ];

    protected array $publishable_config = [
        [
            'key' => 'text-tokenization.drivers.x-ai',
            'file_path' => 'text-tokenization/drivers/x-ai.php',
            'groups' => ['llms', 'llms.tt', 'llms.tt.x-ai']
        ],
        [
            'key' => 'chat-completions.drivers.x-ai',
            'file_path' => 'chat-completions/drivers/x-ai.php',
            'groups' => ['llms', 'llms.cc', 'llms.cc.x-ai']
        ],
    ];

    protected function mainBooted(): void
    {
        AITokenizer::extend('x-ai', fn() => new xAITokenizationDriver());
        AICompletions::extend('x-ai', fn() => new xAICompletionsDriver());
    }
}
