<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MasterClientsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use APIToolkit\Entities\ID;
use Datev\API\Online\Support\PageResult;
use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\CorporateStructures\CorporateStructure;
use Datev\Entities\Online\MasterClients\MasterClients\{MasterClient, MasterClientSearch, MasterClients};
use InvalidArgumentException;

/**
 * master-data:master-clients v3: Mandantenstammdaten.
 *
 * Query-Parameter für search()/searchPage(): business-partner-id,
 * data-environment-number, expand, search-term, status, skip, top (max. 100),
 * orderby, is-consultant-client. get()/getConsultantClient(): business-partner-id
 * (nur get), expand. Wahrheitswerte werden als true/false gesendet.
 */
class MasterClientsEndpoint extends EndpointAbstract {
    protected string $endpoint = 'master-clients';

    /**
     * Mit $ifNoneMatch (ETag) liefert ein unveränderter Mandant 304 und die Methode null.
     *
     * @param array<string, mixed> $queryParams
     */
    public function get(ID|string|null $masterClientId = null, array $queryParams = [], ?string $ifNoneMatch = null): ?MasterClient {
        $id = $this->requireId($masterClientId);

        return $this->logDebugWithTimer(
            fn () => $this->fetchMasterClient("{$this->getEndpointUrl()}/" . self::pathSegment($id), $queryParams, $ifNoneMatch),
            "Fetching MasterClient (ID: {$id})"
        );
    }

    /**
     * Beratermandant zum Mandanten (GET .../{id}/consultant-client).
     *
     * @param array<string, mixed> $queryParams
     */
    public function getConsultantClient(ID|string $masterClientId, array $queryParams = [], ?string $ifNoneMatch = null): ?MasterClient {
        $id = $this->requireId($masterClientId);

        return $this->logDebugWithTimer(
            fn () => $this->fetchMasterClient("{$this->getEndpointUrl()}/" . self::pathSegment($id) . '/consultant-client', $queryParams, $ifNoneMatch),
            "Fetching consultant client of MasterClient (ID: {$id})"
        );
    }

    public function getCorporateStructure(ID|string $masterClientId): ?CorporateStructure {
        $id = $this->requireId($masterClientId);

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/" . self::pathSegment($id) . '/corporate-structure');

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CorporateStructure::fromJson($response, self::$logger);
        }, "Fetching corporate structure of MasterClient (ID: {$id})");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = []): ?MasterClients {
        return $this->logDebugWithTimer(fn () => $this->fetchSearch($queryParams)[0], 'Searching MasterClients');
    }

    /**
     * Wie search(), zusätzlich mit der Gesamtzahl aus dem Header Total-Count.
     *
     * @param array<string, mixed> $queryParams
     * @return PageResult<MasterClient>
     */
    public function searchPage(array $queryParams = []): PageResult {
        return $this->logDebugWithTimer(function () use ($queryParams) {
            [$items, $total] = $this->fetchSearch($queryParams);

            return new PageResult($items, $total);
        }, 'Searching MasterClients (paged)');
    }

    /**
     * @param array<string, mixed> $queryParams
     * @return array{0: ?MasterClients, 1: ?int}
     */
    private function fetchSearch(array $queryParams): array {
        $response = $this->requestResponse('GET', self::withQuery($this->getEndpointUrl(), $queryParams), [], 200);
        $body = (string) $response->getBody();
        $total = $response->getHeaderLine('Total-Count');

        return [
            ($body === '' || $body === '[]') ? null : MasterClients::fromJson($body, self::$logger),
            is_numeric($total) ? (int) $total : null,
        ];
    }

    /**
     * Mehrere Mandanten über ihre IDs (POST /master-clients/search). Der Aufruf
     * liest nur und darf deshalb wiederholt werden.
     */
    public function searchByIds(MasterClientSearch $search, bool $expand = false): ?MasterClients {
        return $this->logDebugWithTimer(function () use ($search, $expand) {
            $urlPath = self::withQuery("{$this->getEndpointUrl()}/search", ['expand' => $expand]);
            $response = parent::postContents(self::payload($search), ['retry_non_idempotent' => true], $urlPath, 200);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MasterClients::fromJson($response, self::$logger);
        }, 'Searching MasterClients by IDs');
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    private function fetchMasterClient(string $urlPath, array $queryParams, ?string $ifNoneMatch): ?MasterClient {
        $options = $ifNoneMatch !== null ? ['headers' => ['if-none-match' => $ifNoneMatch]] : [];
        $response = $this->requestResponse('GET', self::withQuery($urlPath, $queryParams), $options, [200, 304]);
        $body = (string) $response->getBody();

        if ($response->getStatusCode() === 304 || $body === '' || $body === '[]') {
            return null;
        }

        return MasterClient::fromJson($body, self::$logger);
    }

    private function requireId(ID|string|null $masterClientId): string {
        $id = $masterClientId === null ? '' : self::idToString($masterClientId);
        if ($id === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Master-Client-ID is required');
        }

        return $id;
    }
}
