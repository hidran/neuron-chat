<?php

declare(strict_types=1);

namespace App\Neuron;

use App\Models\ChatMessage;
use DB;
use NeuronAI\Agent;
use NeuronAI\Chat\History\EloquentChatHistory;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\SystemPrompt;

final class ChatAgent extends Agent
{
    public function __construct(
        protected AIProviderInterface $provider,
    ) {
    }


    public function instructions(): string
    {
        $prompt = new SystemPrompt(
            background: [
                'You are an AI assistant helping PHP and Laravel developers.',
            ],
            steps: [
                'Understand the user request.',
                'Use the provided context (if any) without exposing sensitive data.',
                'Answer concisely with practical guidance.',
            ],
            output: [
                'Use Markdown.',
                'Prefer bullet points and short paragraphs.',
            ],
        );

        return (string)$prompt;
    }

    public function chatHistory(): EloquentChatHistory
    {
        return new EloquentChatHistory(
            threadId: 'CHAT_THREAD_ID',
            modelClass: ChatMessage::class,
            contextWindow: 50000
        );
    }
}
