<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentsEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use APIToolkit\Entities\ID;
use Datev\Entities\Online\Common\Documents\BinaryDocument;
use Datev\Entities\Online\SmartTransfer\Documents\{DocumentContents, DocumentInfo, Documents};
use Psr\Http\Message\StreamInterface;

/**
 * Operationen auf einem einzelnen Dokument, die smarttransfer:inbound und :outbound
 * gleich anbieten (/Documents/{id}/…). Die Aktionen antworten laut Spec mit einer
 * Ganzzahl; sie kommt unverändert zurück.
 */
abstract class DocumentsEndpointAbstract extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Documents';

    /**
     * Ruft ein Dokument ab. Die Spec beschreibt die Antwort als JSON-Liste der
     * Dokumentmodelle, der Parameter type (Standard pdf) und /Types sprechen für eine
     * Datei. JSON wird deshalb als Documents gelesen, alles andere als BinaryDocument.
     *
     * @param string|null $type Darstellung; welche es gibt, liefert getTypes()
     */
    public function download(ID|int $id, ?string $type = null): Documents|BinaryDocument|null {
        $segment = $this->idSegment($id);

        return $this->logDebugWithTimer(function () use ($segment, $type) {
            $urlPath = self::withQuery("{$this->getEndpointUrl()}/{$segment}", ['type' => $type]);
            $response = $this->requestResponse('GET', $urlPath, ['headers' => $this->apiHeaders(['Accept' => '*/*'])], 200);
            $body = (string) $response->getBody();

            if ($body === '') {
                return null;
            }

            return str_contains(strtolower($response->getHeaderLine('Content-Type')), 'json')
                ? Documents::fromJson($body, self::$logger)
                : BinaryDocument::fromResponse($response);
        }, "Downloading SmartTransfer document ({$segment})");
    }

    /**
     * Anhang samt Inhalt (Base64 in data).
     */
    public function getAttachment(ID|int $id, ID|int $attachmentId): ?DocumentContents {
        $segment = $this->idSegment($id);
        $attachment = $this->idSegment($attachmentId, 'Attachment-ID');

        return $this->logDebugWithTimer(function () use ($segment, $attachment) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/{$segment}/attachments/{$attachment}");

            return $body === null ? null : DocumentContents::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer attachment ({$segment}/{$attachment})");
    }

    /**
     * Darstellungen, in denen das Dokument abrufbar ist (Werte für download()).
     * smarttransfer:outbound beschreibt die Antwort als Textliste, :inbound als
     * Dokumentliste; gelesen wird die Textliste.
     *
     * @return array<int, string>
     */
    public function getTypes(ID|int $id): array {
        $segment = $this->idSegment($id);

        return $this->logDebugWithTimer(function () use ($segment) {
            $decoded = json_decode($this->apiRequest('GET', "{$this->getEndpointUrl()}/{$segment}/Types") ?? '[]', true);

            return is_array($decoded) && array_is_list($decoded) ? array_values(array_map('strval', array_filter($decoded, 'is_scalar'))) : [];
        }, "Fetching SmartTransfer document types ({$segment})");
    }

    public function getInfo(ID|int $id): ?DocumentInfo {
        $segment = $this->idSegment($id);

        return $this->logDebugWithTimer(function () use ($segment) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/{$segment}/Info");

            return $body === null ? null : DocumentInfo::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer document info ({$segment})");
    }

    /**
     * Lädt einen privaten Anhang hoch (nur für das eigene Konto sichtbar).
     */
    public function uploadPrivateAttachment(ID|int $id, string|StreamInterface $attachment, string $filename): ?Documents {
        $body = $this->postAttachment($id, 'PrivateAttachment', $attachment, $filename);

        return $body === null ? null : Documents::fromJson($body, self::$logger);
    }

    public function deletePrivateAttachment(ID|int $id): ?Documents {
        $body = $this->deleteAttachment($id, 'PrivateAttachment');

        return $body === null ? null : Documents::fromJson($body, self::$logger);
    }

    public function release(ID|int $id): ?int {
        return $this->documentAction($id, 'Release');
    }

    public function markDeleted(ID|int $id): ?int {
        return $this->documentAction($id, 'MarkDeleted');
    }

    public function reprocess(ID|int $id): ?int {
        return $this->documentAction($id, 'Reprocess');
    }

    public function moveToAllbox(ID|int $id): ?int {
        return $this->documentAction($id, 'MoveToAllbox');
    }

    public function restoreFromAllbox(ID|int $id): ?int {
        return $this->documentAction($id, 'RestoreFromAllbox');
    }

    /**
     * PUT /Documents/{id}/{action} ohne Body. Die Aktion stößt einen Vorgang an (Versand, Freigabe,
     * Neuverarbeitung) und wird nie wiederholt.
     */
    protected function documentAction(ID|int $id, string $action): ?int {
        $segment = $this->idSegment($id);

        return $this->logDebugWithTimer(
            fn () => self::toInt($this->apiRequest('PUT', "{$this->getEndpointUrl()}/{$segment}/{$action}", ['idempotent' => false, 'retry_non_idempotent' => false], [200, 204])),
            "SmartTransfer document action {$action} ({$segment})"
        );
    }

    protected function postAttachment(ID|int $id, string $kind, string|StreamInterface $attachment, string $filename): ?string {
        $segment = $this->idSegment($id);

        return $this->logDebugWithTimer(
            fn () => $this->apiUpload("{$this->getEndpointUrl()}/{$segment}/{$kind}", [['name' => 'attachment', 'contents' => $attachment, 'filename' => $filename]]),
            "Uploading SmartTransfer {$kind} '{$filename}' ({$segment})"
        );
    }

    protected function deleteAttachment(ID|int $id, string $kind): ?string {
        $segment = $this->idSegment($id);

        return $this->logDebugWithTimer(
            fn () => $this->apiRequest('DELETE', "{$this->getEndpointUrl()}/{$segment}/{$kind}", [], [200, 204]),
            "Deleting SmartTransfer {$kind} ({$segment})"
        );
    }
}
