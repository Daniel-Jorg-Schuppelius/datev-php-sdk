<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : LogsEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use APIToolkit\Entities\ID;
use Datev\Entities\Online\SmartTransfer\Logs\{Log, Logs};
use Datev\Entities\Online\SmartTransfer\ODataQuery;

/**
 * Protokolleinträge des SmartTransfer-Kontos (/Logs).
 */
abstract class LogsEndpointAbstract extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Logs';

    public function search(?ODataQuery $query = null): ?Logs {
        return $this->logDebugWithTimer(function () use ($query) {
            $body = $this->fetchList($this->getEndpointUrl(), $query);

            return $body === null ? null : Logs::fromJson($body, self::$logger);
        }, 'Searching SmartTransfer logs');
    }

    /**
     * @param string|null $select OData-$select
     */
    public function get(ID|int|null $id = null, ?string $select = null): ?Log {
        $segment = $this->idSegment($id, 'Log-ID');

        return $this->logDebugWithTimer(function () use ($segment, $select) {
            $body = $this->apiRequest('GET', self::withQuery("{$this->getEndpointUrl()}/{$segment}", ['$select' => $select]));

            return $body === null ? null : Log::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer log ({$segment})");
    }
}
