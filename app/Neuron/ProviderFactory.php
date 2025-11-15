<?php

declare(strict_types=1);

namespace App\Neuron;

use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\Anthropic\Anthropic;
use NeuronAI\Providers\Gemini\Gemini;
use NeuronAI\Providers\HttpClientOptions;
use NeuronAI\Providers\Ollama\Ollama;
use NeuronAI\Providers\OpenAI\Responses\OpenAIResponses;

final class ProviderFactory
{
    public static function make(string $slug): AIProviderInterface
    {
        return match ($slug) {
            'anthropic' => new Anthropic(
                key: (string)env('ANTHROPIC_API_KEY'),
                model: (string)env('ANTHROPIC_MODEL', 'claude-3-5-sonnet-latest'),
            ),
            'gemini' => new Gemini(
                key: (string)env('GEMINI_API_KEY'),
                model: (string)env('GEMINI_MODEL', 'gemini-1.5-pro'),
            ),
            'ollama' => new Ollama(
                url: (string)env('OLLAMA_URL', 'http://localhost:11434'),
                model: (string)env('OLLAMA_MODEL', 'llama3:8b'),
            ),
            default => new OpenAIResponses(
                key: config('services.openai.key'),
                model: config('services.openai.model'),
                parameters: [], // Add custom params (temperature, logprobs, etc)
                strict_response: false, // Strict structured output
                httpOptions: new HttpClientOptions(timeout: 30),
            ),
        };
    }
}
