<?php

declare(strict_types=1);

namespace App\Neuron;

final class SlackConfig
{
    public function __construct(
        public readonly bool $enabled,
        public readonly ?string $channel,
    ) {
    }

    public function shouldSend(): bool
    {
        return $this->enabled && !empty($this->channel);
    }
}
