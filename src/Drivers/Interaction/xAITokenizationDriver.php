<?php

namespace LLMSpeak\xAI\Drivers\Interaction;

use LLMSpeak\Core\DTO\Primitives\Token;
use LLMSpeak\Core\NeuralModels\TokenizationModel;
use LLMSpeak\Core\DTO\Schema\Tokenization\TokenizedText;
use LLMSpeak\Core\Drivers\Interaction\ModelTokenizationDriver;

class xAITokenizationDriver extends ModelTokenizationDriver
{
    protected string $driver_name = 'x-ai';

    /**
     * @param array<string> $input
     * @param TokenizationModel $neural_model
     * @return array
     */
    protected function generateRequestBody(array $input, TokenizationModel $neural_model): array
    {
        return array_map(fn(string $text) => [
            'text' => $text,
            'model' => $neural_model->modelId(),
        ], $input);
    }

    protected function generateTokenizedText(array $output): array
    {
        [$token_ids] = array_values($output);
        $token_set = array_map(fn(array $raw_token) => new TokenizedText(
            id: $raw_token['token_id'],
            string_represented: $raw_token['string_token'],
            token: new Token($raw_token['token_bytes']),
        ), $token_ids);

        return [$token_set];
    }
}
