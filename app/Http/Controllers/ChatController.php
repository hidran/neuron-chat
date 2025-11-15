<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Neuron\ChatInput;
use App\Neuron\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ChatController extends Controller
{
    public function __construct(
        private readonly ChatService $chatService,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'provider' => ['sometimes', 'string', 'in:openai,anthropic,gemini,ollama'],
            'message' => ['required', 'string'],
            'slack.enabled' => ['sometimes', 'boolean'],
            'slack.channel' => ['sometimes', 'string', 'nullable'],
            'googleDocs.documentId' => ['sometimes', 'string', 'nullable'],
            'googleDocs.useAsContext' => ['sometimes', 'boolean'],
            'googleDocs.appendReply' => ['sometimes', 'boolean'],
        ]);

        $input = ChatInput::fromArray($data);

        try {
            $result = $this->chatService->handle($input);

            return response()->json($result->toArray());
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Internal error',
                'message' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
