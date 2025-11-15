<?php

declare(strict_types=1);

namespace App\Neuron;

final class ChatResult
{
    public function __construct(
        public readonly string $reply,
        public readonly string $providerSlug,
        public readonly bool $sentToSlack,
        public readonly ?string $googleDocId,
    ) {
    }

    public function toArray(): array
    {
        return [
            'reply'       => $this->reply,
            'provider'    => $this->providerSlug,
            'sentToSlack' => $this->sentToSlack,
            'googleDocId' => $this->googleDocId,
        ];
    }
}
