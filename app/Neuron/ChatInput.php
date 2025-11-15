<?php

namespace App\Neuron;

final readonly class ChatInput
{
    public function __construct(
        public readonly string $providerSlug,
        public readonly string $message,
        public readonly SlackConfig $slack,
        public readonly GoogleDocsConfig $googleDocs,
    ) {
    }

    /**
     * Factory da payload validato della request.
     */
    public static function fromArray(array $data): self
    {
        $providerSlug = (string)($data['provider'] ?? 'openai');
        $message = trim((string)($data['message'] ?? ''));

        $slack = new SlackConfig(
            enabled: (bool)data_get($data, 'slack.enabled', false),
            channel: data_get($data, 'slack.channel'),
        );

        $googleDocs = new GoogleDocsConfig(
            documentId: data_get($data, 'googleDocs.documentId'),
            useAsContext: (bool)data_get($data, 'googleDocs.useAsContext', false),
            appendReply: (bool)data_get($data, 'googleDocs.appendReply', false),
        );

        return new self($providerSlug, $message, $slack, $googleDocs);
    }
}
