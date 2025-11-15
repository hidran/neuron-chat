<?php

declare(strict_types=1);

namespace App\Neuron;

use App\Integration\GoogleDocsService;
use App\Integration\SlackNotifier;
use NeuronAI\Chat\Messages\UserMessage;

final readonly class ChatService
{
    public function __construct(
        private SlackNotifier $slackNotifier,
    ) {
    }

    public function handle(ChatInput $input): ChatResult
    {
        $contextSnippet = '';
        $docsService = null;
        $message = $input->message;
        if ($input->googleDocs->shouldLoadContext()) {
            $docsService = new GoogleDocsService();
            $docText = $docsService->getDocumentText($input->googleDocs->documentId ?? '');
            $contextSnippet = $docText;
            $message .= $contextSnippet;
        }

        $provider = ProviderFactory::make($input->providerSlug);
        $agent = new ChatAgent($provider);
        try {
            $response = $agent->chat(
                new UserMessage($message)
            );
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        $replyText = $response->getContent();

        $sentToSlack = false;
        if ($input->slack->shouldSend()) {
            $this->slackNotifier->sendMessage(
                $input->slack->channel ?? '',
                $replyText,
            );
            $sentToSlack = true;
        }

        if ($input->googleDocs->shouldAppendReply()) {
            $docsService ??= new GoogleDocsService();
            $docsService->appendText($input->googleDocs->documentId ?? '', $replyText);
        }

        return new ChatResult(
            reply: $replyText,
            providerSlug: $input->providerSlug,
            sentToSlack: $sentToSlack,
            googleDocId: $input->googleDocs->documentId,
        );
    }
}
