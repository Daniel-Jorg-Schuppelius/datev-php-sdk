<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SentboxEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferOutbound;

use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SmartTransferEndpointAbstract;
use Datev\Entities\Online\SmartTransfer\Documents\Documents;
use Datev\Entities\Online\SmartTransfer\ODataQuery;

/**
 * smarttransfer:outbound: versandte Dokumente.
 */
class SentboxEndpoint extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Documents/Sentbox';

    public function search(?ODataQuery $query = null): ?Documents {
        return $this->logDebugWithTimer(function () use ($query) {
            $body = $this->fetchList($this->getEndpointUrl(), $query);

            return $body === null ? null : Documents::fromJson($body, self::$logger);
        }, 'Searching SmartTransfer sentbox');
    }
}
