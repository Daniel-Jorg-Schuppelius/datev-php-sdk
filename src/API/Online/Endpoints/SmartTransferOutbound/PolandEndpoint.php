<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PolandEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferOutbound;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SmartTransferEndpointAbstract;
use Datev\Entities\Online\SmartTransferOutbound\Poland\KsefOutboundDetails;

/**
 * smarttransfer:outbound: KSeF-Angaben (Polen) zu gesendeten Dokumenten.
 */
class PolandEndpoint extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Gov/Poland/Documents';

    public function getSent(ID|int $documentId): ?KsefOutboundDetails {
        $segment = $this->idSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/sent/{$segment}");

            return $body === null ? null : KsefOutboundDetails::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer KSeF details ({$segment})");
    }
}
