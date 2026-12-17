<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiQuery.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

/**
 * Query nach der OpenAPI-Vorgabe für Query-Parameter (style form, explode): Listen als
 * wiederholter Schlüssel (include=a&include=b), Wahrheitswerte als true/false.
 * http_build_query schriebe include[0]=a und forceorder=1. Für Desktop und Online,
 * deren Endpunkt-Hierarchien getrennt sind.
 */
trait OpenApiQuery {
    /**
     * @param array<string, mixed> $queryParams
     * @param array<string, mixed> $options
     * @param int|array<int, int> $statusCode
     */
    protected function getContents(array $queryParams = [], array $options = [], ?string $urlPath = null, int|array $statusCode = 200): string {
        return parent::getContents([], $options, self::withQuery($urlPath ?? $this->getEndpointUrl(), $queryParams), $statusCode);
    }

    /**
     * Hängt die Query an einen Pfad, auch für Schreibwege und eigene Requests.
     *
     * @param array<string, mixed> $queryParams
     */
    protected static function withQuery(string $urlPath, array $queryParams): string {
        $pairs = [];
        foreach ($queryParams as $name => $value) {
            foreach (is_array($value) && array_is_list($value) ? $value : [$value] as $item) {
                $pair = http_build_query([$name => is_bool($item) ? ($item ? 'true' : 'false') : $item]);
                if ($pair !== '') {
                    $pairs[] = $pair;
                }
            }
        }

        return $pairs === [] ? $urlPath : $urlPath . (str_contains($urlPath, '?') ? '&' : '?') . implode('&', $pairs);
    }
}
