<?php

declare(strict_types=1);

namespace App\Neuron;

final class GoogleDocsConfig
{
    public function __construct(
        public readonly ?string $documentId,
        public readonly bool $useAsContext,
        public readonly bool $appendReply,
    ) {
    }

    public function hasDocument(): bool
    {
        return !empty($this->documentId);
    }

    public function shouldLoadContext(): bool
    {
        return $this->hasDocument() && $this->useAsContext;
    }

    public function shouldAppendReply(): bool
    {
        return $this->hasDocument() && $this->appendReply;
    }
}
