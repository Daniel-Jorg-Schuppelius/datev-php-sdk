<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MyTaxIncomeTaxDocuments;

use APIToolkit\Entities\ID;
use Datev\API\Online\Support\PageResult;
use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MyTaxIncomeTaxDocuments\Clients\{ClientInfo, ClientInfos};
use InvalidArgumentException;

/**
 * my-tax:income-tax-documents v1: Mandanten von DATEV Meine Steuern.
 * Die client-id hat die Form "Beraternummer-Mandantennummer-Basisnummer".
 *
 * Query-Parameter für search()/searchPage(): top (Standard 500), skip,
 * search-text, hide-inactive-omd-clients (true/false).
 */
class ClientsEndpoint extends EndpointAbstract {
    protected string $endpoint = 'clients';

    public function get(ID|string|null $clientId = null): ?ClientInfo {
        $id = $clientId === null ? '' : self::idToString($clientId);
        if ($id === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client-ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/" . self::pathSegment($id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientInfo::fromJson($response, self::$logger);
        }, "Fetching MyTax client (ID: {$id})");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = []): ?ClientInfos {
        return $this->logDebugWithTimer(fn () => $this->fetchSearch($queryParams)[0], 'Searching MyTax clients');
    }

    /**
     * Wie search(), zusätzlich mit der Gesamtzahl aus dem Header Total-Items.
     *
     * @param array<string, mixed> $queryParams
     * @return PageResult<ClientInfo>
     */
    public function searchPage(array $queryParams = []): PageResult {
        return $this->logDebugWithTimer(function () use ($queryParams) {
            [$items, $total] = $this->fetchSearch($queryParams);

            return new PageResult($items, $total);
        }, 'Searching MyTax clients (paged)');
    }

    /**
     * @param array<string, mixed> $queryParams
     * @return array{0: ?ClientInfos, 1: ?int}
     */
    private function fetchSearch(array $queryParams): array {
        $response = $this->requestResponse('GET', self::withQuery($this->getEndpointUrl(), $queryParams), [], 200);
        $body = (string) $response->getBody();
        $total = $response->getHeaderLine('Total-Items');

        return [
            ($body === '' || $body === '[]') ? null : ClientInfos::fromJson($body, self::$logger),
            is_numeric($total) ? (int) $total : null,
        ];
    }
}
