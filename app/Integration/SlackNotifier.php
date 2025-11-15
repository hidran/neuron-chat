<?php

declare(strict_types=1);

namespace App\Integration;

use Illuminate\Support\Facades\Http;

final class SlackNotifier
{
    public function __construct(
        private readonly ?string $botToken = null,
    ) {
    }

    public function sendMessage(string $channel, string $text): void
    {
        $token = $this->botToken ?? env('SLACK_BOT_TOKEN');

        if ($token === null || $token === '' || $channel === '' || $text === '') {
            return;
        }

        Http::withToken($token)
            ->post('https://slack.com/api/chat.postMessage', [
                'channel' => $channel,
                'text'    => $text,
            ]);
        // Volendo puoi aggiungere logging su $response->failed().
    }
}
