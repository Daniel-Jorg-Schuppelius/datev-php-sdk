<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : RelationTargetsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use APIToolkit\API\Pagination\{CursorPage, CursorPaginator};
use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\RelationTargets\{RelationTarget, RelationTargets};
use Generator;

/**
 * master-data:master-clients v3: mögliche Beziehungsziele (Personen, Ehen) eines
 * Datenbestands, cursor-paginiert (page-size, cursor; Folgeseite im Header Next-Cursor).
 *
 * Query-Parameter: search-term, type (Liste: natural_person, legal_person, marriage), page-size.
 */
class RelationTargetsEndpoint extends EndpointAbstract {
    protected string $endpoint = 'relation-targets';

    /**
     * Eine Seite; die Einträge sind RelationTarget-Entitäten.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getPage(int $dataEnvironmentNumber, array $queryParams = [], ?string $cursor = null): CursorPage {
        return $this->logDebugWithTimer(function () use ($dataEnvironmentNumber, $queryParams, $cursor) {
            $urlPath = self::withQuery($this->getEndpointUrl(), ['data-environment-number' => $dataEnvironmentNumber, 'cursor' => $cursor] + $queryParams);
            $response = $this->requestResponse('GET', $urlPath, [], 200);
            $body = (string) $response->getBody();

            $items = ($body === '' || $body === '[]') ? [] : RelationTargets::fromJson($body, self::$logger)->getValues();

            return new CursorPage($items, $response->getHeaderLine('Next-Cursor'));
        }, "Fetching RelationTargets (data environment {$dataEnvironmentNumber})");
    }

    /**
     * Alle Beziehungsziele über sämtliche Seiten.
     *
     * @param array<string, mixed> $queryParams
     * @return Generator<int, RelationTarget>
     */
    public function iterate(int $dataEnvironmentNumber, array $queryParams = [], ?int $maxPages = null): Generator {
        yield from new CursorPaginator(
            fn (?string $cursor): CursorPage => $this->getPage($dataEnvironmentNumber, $queryParams, $cursor),
            $maxPages
        );
    }
}
