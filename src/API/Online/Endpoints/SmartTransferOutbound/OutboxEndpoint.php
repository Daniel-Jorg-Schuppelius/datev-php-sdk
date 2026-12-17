<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OutboxEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferOutbound;

use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SmartTransferEndpointAbstract;
use Datev\Entities\Online\SmartTransfer\Documents\Documents;
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use Psr\Http\Message\StreamInterface;

/**
 * smarttransfer:outbound: Postausgang (noch nicht versandte Dokumente).
 */
class OutboxEndpoint extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Documents/Outbox';

    public function search(?ODataQuery $query = null): ?Documents {
        return $this->logDebugWithTimer(function () use ($query) {
            $body = $this->fetchList($this->getEndpointUrl(), $query);

            return $body === null ? null : Documents::fromJson($body, self::$logger);
        }, 'Searching SmartTransfer outbox');
    }

    /**
     * Lädt ein PDF, einen Datensatz oder einen Datensatz mit PDF-Ansicht bzw. Anhang
     * in den Postausgang; die API antwortet mit einer Ganzzahl.
     *
     * @param array<int, array{contents: string|StreamInterface, filename: string}> $files
     */
    public function upload(array $files): ?int {
        return $this->logDebugWithTimer(
            fn () => self::toInt($this->apiUpload($this->getEndpointUrl(), self::fileParts('files', $files))),
            'Uploading SmartTransfer outbox documents (' . count($files) . ' files)'
        );
    }
}
