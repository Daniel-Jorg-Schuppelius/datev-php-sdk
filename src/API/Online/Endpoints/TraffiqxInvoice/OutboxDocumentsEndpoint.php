<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OutboxDocumentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\TraffiqxInvoice;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\TraffiqxScopedEndpointAbstract;
use Datev\Entities\Online\Common\Documents\BinaryDocument;
use Datev\Entities\Online\TraffiqxInvoice\OutboxDocuments\{DocumentStatus, OutboxDocumentIds, OutboxMetadata};

/**
 * traffiqx:invoice v1: Postausgang (versandte Rechnungen).
 *
 * Query-Parameter für search(): downloaded (true/false), status
 * (inProcess, sent, error, deleted, userAction).
 */
class OutboxDocumentsEndpoint extends TraffiqxScopedEndpointAbstract {
    protected string $endpointSuffix = 'outbox-documents';

    /**
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = []): ?OutboxDocumentIds {
        return $this->logDebugWithTimer(function () use ($queryParams) {
            $response = parent::getContents([], ['headers' => $this->withAppHeader()], self::withQuery($this->getEndpointUrl(), $queryParams));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return OutboxDocumentIds::fromJson($response, self::$logger);
        }, 'Searching TRAFFIQX outbox documents');
    }

    /**
     * Versandtes Dokument als ZIP; solange es noch verarbeitet wird, antwortet die
     * API mit 202 und dem Verarbeitungsstand.
     */
    public function download(ID|string $documentId): BinaryDocument|DocumentStatus|null {
        $segment = $this->documentSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $response = $this->requestResponse('GET', "{$this->getEndpointUrl()}/{$segment}", ['headers' => $this->withAppHeader(['Accept' => 'application/zip, application/json'])], [200, 202]);
            $body = (string) $response->getBody();

            if ($body === '') {
                return null;
            }

            return $response->getStatusCode() === 202 ? DocumentStatus::fromJson($body, self::$logger) : BinaryDocument::fromResponse($response);
        }, "Downloading TRAFFIQX outbox document ({$segment})");
    }

    public function getStatus(ID|string $documentId): ?DocumentStatus {
        $segment = $this->documentSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $response = parent::getContents([], ['headers' => $this->withAppHeader()], "{$this->getEndpointUrl()}/{$segment}/status");

            return ($response === '' || $response === '[]') ? null : DocumentStatus::fromJson($response, self::$logger);
        }, "Fetching TRAFFIQX outbox status ({$segment})");
    }

    public function getMetadata(ID|string $documentId): ?OutboxMetadata {
        $segment = $this->documentSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $response = parent::getContents([], ['headers' => $this->withAppHeader()], "{$this->getEndpointUrl()}/{$segment}/metadata");

            return ($response === '' || $response === '[]') ? null : OutboxMetadata::fromJson($response, self::$logger);
        }, "Fetching TRAFFIQX outbox metadata ({$segment})");
    }
}
