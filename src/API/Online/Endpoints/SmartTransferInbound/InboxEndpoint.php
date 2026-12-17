<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : InboxEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferInbound;

use CommonToolkit\Helper\Data\NumberHelper;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SmartTransferEndpointAbstract;
use Datev\Entities\Online\SmartTransfer\Documents\Documents;
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use Psr\Http\Message\StreamInterface;

/**
 * smarttransfer:inbound: Posteingang. Abholen läuft über die wartenden Dokumente,
 * den Abruf je Dokument (DocumentsEndpoint::download) und commitDownload().
 */
class InboxEndpoint extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Documents/Inbox';

    public function search(?ODataQuery $query = null): ?Documents {
        return $this->logDebugWithTimer(function () use ($query) {
            $body = $this->fetchList($this->getEndpointUrl(), $query);

            return $body === null ? null : Documents::fromJson($body, self::$logger);
        }, 'Searching SmartTransfer inbox');
    }

    /**
     * Lädt ein Dokument in den Posteingang; die API antwortet mit einer Ganzzahl.
     */
    public function upload(string|StreamInterface $file, string $filename): ?int {
        return $this->logDebugWithTimer(
            fn () => self::toInt($this->apiUpload($this->getEndpointUrl(), [['name' => 'upload', 'contents' => $file, 'filename' => $filename]])),
            "Uploading SmartTransfer inbox document '{$filename}'"
        );
    }

    public function getWaitingDocumentsInfo(): ?Documents {
        return $this->logDebugWithTimer(function () {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/WaitingDocuments/Info");

            return $body === null ? null : Documents::fromJson($body, self::$logger);
        }, 'Fetching SmartTransfer waiting documents info');
    }

    /**
     * IDs der Dokumente, die auf Abholung warten. Die Spec beschreibt die Antwort als
     * Dokumentliste; gelesen werden eine bloße ID-Liste und die IDs einer Dokumentliste.
     *
     * @return array<int, int>
     */
    public function getWaitingDocumentIds(): array {
        return $this->logDebugWithTimer(function () {
            $decoded = json_decode($this->apiRequest('GET', "{$this->getEndpointUrl()}/WaitingDocuments/Ids") ?? '[]', true);
            $items = is_array($decoded) && !array_is_list($decoded) ? ($decoded['value'] ?? []) : $decoded;

            $ids = [];
            foreach (is_array($items) ? $items : [] as $item) {
                $id = NumberHelper::toIntOrNull(is_array($item) ? ($item['id'] ?? null) : $item);
                if ($id !== null) {
                    $ids[] = $id;
                }
            }

            return $ids;
        }, 'Fetching SmartTransfer waiting document ids');
    }

    /**
     * Bestätigt die Abholung der genannten Dokumente. Ein Zustandswechsel: nach
     * verlorener Antwort wird nicht wiederholt.
     *
     * @param array<int, int> $documentIds
     */
    public function commitDownload(array $documentIds): ?Documents {
        $ids = array_map('intval', array_values($documentIds));

        return $this->logDebugWithTimer(function () use ($ids) {
            $body = $this->apiRequest('POST', 'Documents/CommitInboxDownload', ['json' => $ids, 'retry_non_idempotent' => false], [200, 204]);

            return $body === null ? null : Documents::fromJson($body, self::$logger);
        }, 'Committing SmartTransfer inbox download (' . count($ids) . ' documents)');
    }
}
