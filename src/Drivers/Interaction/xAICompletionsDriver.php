<?php

namespace LLMSpeak\xAI\Drivers\Interaction;

use LLMSpeak\Core\Collections\ChatConversation;
use LLMSpeak\Core\DTO\Primitives\TextObject;
use LLMSpeak\Core\DTO\Schema\Completions\ContentMessage;
use LLMSpeak\Core\DTO\Schema\Completions\MultiTextContentMessage;
use LLMSpeak\Core\DTO\Schema\Completions\TextOnlyContentMessage;
use LLMSpeak\Core\Enums\ConversationRole;
use LLMSpeak\Core\NeuralModels\CompletionsModel;
use LLMSpeak\Core\Drivers\Interaction\ModelCompletionsDriver;
use Symfony\Component\VarDumper\VarDumper;

class xAICompletionsDriver extends ModelCompletionsDriver
{
    protected string $driver_name = 'x-ai';

    /**
     * @param array<ChatConversation> $input
     * @param CompletionsModel $neural_model
     * @return array
     */
    protected function generateRequestBody(array $input, CompletionsModel $neural_model): array
    {
        return array_map(function(ChatConversation|array $conversation) use($neural_model) {
            $results = [
                'model'  => $neural_model->modelId(),
                'messages' => array_map(function(ContentMessage|array $message) {
                    if(is_array($message))
                    {
                        $all_strings = true;
                        foreach($message as $msg)
                        {
                            if(!($msg instanceof TextOnlyContentMessage))
                            {
                                $all_strings = false;
                                break;
                            }
                        }

                        if($all_strings)
                        {
                            $content = array_map(fn(TextOnlyContentMessage $msg) => (new TextObject($msg->content->toValue())) , $message);
                            return MultiTextContentMessage::from([
                                'role' => ConversationRole::USER->value,
                                'content' => $content
                            ])->toArray();
                        }
                        // if all messages are strings, this is a user message

                    }
                    else
                    {
                        switch($message_class = $message::class)
                        {
                            case TextOnlyContentMessage::class:
                                return $message->toArray();

                            default:
                                dd("Support this kind of message", $message, $message_class);
                        }
                    }

                    return '';
                }, $conversation->all()),
                'max_tokens' => $neural_model->maxTokens(),
                'temperature' => $neural_model->temperature(),
                'top_p' => $neural_model->topP(),
                'frequency_penalty' => $neural_model->frequencyPenalty(),
                'presence_penalty' => $neural_model->presencePenalty(),
                'seed' => $neural_model->seed(),
                'n' => $neural_model->n(),
                'stream' => $neural_model->willStreamResponse(),
            ];

            $original = $neural_model->getOriginal();
            // @todo - apply non-standard options from original

            return array_filter($results, fn($value) => !is_null($value));
        }, $input);
    }

    protected function generateCompletion(array $output): array
    {
        $results = [
            'id'  => $output['id'],
            'usage' => $output['usage'],
            'created_at' => $output['created'],
            'metadata' => [
                'model' => $output['model'] ?? null,
                'object' => $output['object'] ?? null,
                'system_fingerprint' => $output['system_fingerprint'] ?? null,
            ],
            'messages' => array_map(function(array $choice) {
                // @todo - tool choices will undoubetedly be detectable first
                if(isset($choice['message']['content']))
                {
                    $metadata = [
                        'refusal' => $choice['message']['refusal'] ?? null,
                        'index' => $choice['index'],
                        'finish_reason' => $choice['finish_reason'] ?? null,
                    ];
                    return (new TextOnlyContentMessage(
                        ConversationRole::ASSISTANT,
                        new TextObject($choice['message']['content']),
                        $metadata
                    ));
                }
                else
                {
                    dd("Support this kind of response choice", $choice);
                }
            }, $output['choices'])
        ];

        return array_values($results);
    }
}
