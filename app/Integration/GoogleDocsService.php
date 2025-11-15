<?php

declare(strict_types=1);

namespace App\Integration;

use Google_Client;
use Google_Service_Docs;
use Google_Service_Docs_BatchUpdateDocumentRequest;
use Google_Service_Docs_Request;
use RuntimeException;

final class GoogleDocsService
{
    private Google_Service_Docs $docs;

    public function __construct(?string $credentialsPath = null)
    {
        $credentialsPath ??= env('GOOGLE_CREDENTIALS_PATH');

        if (!is_string($credentialsPath) || $credentialsPath === '' || !is_file($credentialsPath)) {
            throw new RuntimeException('Google Docs credentials file not configured. Set GOOGLE_CREDENTIALS_PATH env variable.');
        }

        $client = new Google_Client();
        $client->setApplicationName('Laravel Neuron Chat');
        $client->setScopes([Google_Service_Docs::DOCUMENTS]);
        $client->setAuthConfig($credentialsPath);
        $client->setAccessType('offline');

        $this->docs = new Google_Service_Docs($client);
    }

    public function getDocumentText(string $documentId): string
    {
        $doc = $this->docs->documents->get($documentId);
        $body = $doc->getBody()->getContent();

        $text = '';

        foreach ($body as $struct) {
            $paragraph = $struct->getParagraph();
            if ($paragraph === null) {
                continue;
            }

            foreach ($paragraph->getElements() as $element) {
                $textRun = $element->getTextRun();
                if ($textRun !== null && $textRun->getContent() !== null) {
                    $text .= $textRun->getContent();
                }
            }
        }

        return $text;
    }

    public function appendText(string $documentId, string $text): void
    {
        if ($documentId === '' || $text === '') {
            return;
        }

        $requests = [
            new Google_Service_Docs_Request([
                'insertText' => [
                    'location' => ['index' => 999999],
                    'text'     => "\n\n" . $text,
                ],
            ]),
        ];

        $batchUpdate = new Google_Service_Docs_BatchUpdateDocumentRequest([
            'requests' => $requests,
        ]);

        $this->docs->documents->batchUpdate($documentId, $batchUpdate);
    }
}
