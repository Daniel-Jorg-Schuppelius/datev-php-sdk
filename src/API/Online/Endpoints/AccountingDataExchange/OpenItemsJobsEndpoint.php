<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenItemsJobsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\AccountingDataExchange;

use APIToolkit\API\Pagination\LinkHeader;
use Datev\API\Online\Support\{PageMeta, PageResult};
use Datev\Contracts\Abstracts\API\Online\ClientScopedEndpointAbstract;
use Datev\Entities\Online\AccountingDataExchange\OpenItems\OpenItems;
use InvalidArgumentException;

/**
 * Accounting Data Exchange v1: Ergebnis eines Export-Jobs für offene Posten
 * (application/x-ndjson, seitenweise über den Pflichtparameter page und die
 * x-current-page/x-total-pages-Header).
 */
class OpenItemsJobsEndpoint extends ClientScopedEndpointAbstract {
    protected string $endpointSuffix = 'open-items-jobs';

    /**
     * @return PageResult<\Datev\Entities\Online\AccountingDataExchange\OpenItems\OpenItem>
     */
    public function getPage(string $jobId, int $page = 1): PageResult {
        if ($jobId === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Job-ID is required');
        }

        return $this->logDebugWithTimer(function () use ($jobId, $page) {
            $urlPath = self::withQuery("{$this->getEndpointUrl()}/" . self::pathSegment($jobId), ['page' => $page]);

            $response = $this->requestResponse('GET', $urlPath, ['headers' => ['Accept' => 'application/x-ndjson']], 200);
            $rows = $this->parseNdjson((string) $response->getBody());

            return new PageResult(
                empty($rows) ? null : new OpenItems($rows, self::$logger),
                null,
                LinkHeader::fromResponse($response),
                PageMeta::fromResponse($response)
            );
        }, "Fetching OpenItems job result (ID: {$jobId}, page {$page})");
    }
}
