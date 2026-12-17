<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : InboxDocumentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\TraffiqxInvoice;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\TraffiqxScopedEndpointAbstract;
use Datev\Entities\Online\Common\Documents\BinaryDocument;
use Datev\Entities\Online\TraffiqxInvoice\InboxDocuments\{InboxDocumentIds, InboxMetadata};

/**
 * traffiqx:invoice v1: Posteingang (empfangene Rechnungen).
 *
 * Query-Parameter für search(): downloaded (true/false), from_date, to_date (date-time).
 */
class InboxDocumentsEndpoint extends TraffiqxScopedEndpointAbstract {
    protected string $endpointSuffix = 'inbox-documents';

    /**
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = []): ?InboxDocumentIds {
        return $this->logDebugWithTimer(function () use ($queryParams) {
            $response = parent::getContents([], ['headers' => $this->withAppHeader()], self::withQuery($this->getEndpointUrl(), $queryParams));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return InboxDocumentIds::fromJson($response, self::$logger);
        }, 'Searching TRAFFIQX inbox documents');
    }

    /**
     * Originaldokument samt Anhängen als ZIP.
     */
    public function download(ID|string $documentId): ?BinaryDocument {
        $segment = $this->documentSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $response = $this->requestResponse('GET', "{$this->getEndpointUrl()}/{$segment}", ['headers' => $this->withAppHeader(['Accept' => 'application/zip'])], 200);

            return (string) $response->getBody() === '' ? null : BinaryDocument::fromResponse($response);
        }, "Downloading TRAFFIQX inbox document ({$segment})");
    }

    public function getMetadata(ID|string $documentId): ?InboxMetadata {
        $segment = $this->documentSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $response = parent::getContents([], ['headers' => $this->withAppHeader()], "{$this->getEndpointUrl()}/{$segment}/metadata");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return InboxMetadata::fromJson($response, self::$logger);
        }, "Fetching TRAFFIQX inbox metadata ({$segment})");
    }
}
