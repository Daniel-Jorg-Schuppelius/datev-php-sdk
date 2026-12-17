<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ApiKeyAliases.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use DateTime;

/**
 * Für JSON-Schlüssel, die kein PHP-Bezeichner sind ("$ref", SCIM-URNs,
 * "time_costs (sales_value)"): NamedEntity bildet Schlüssel direkt auf Properties ab
 * und verwarf sie. Gelesen und geschrieben wird unter dem API-Schlüssel.
 */
trait ApiKeyAliases {
    /**
     * @return array<string, string> API-Schlüssel => Property
     */
    abstract public static function apiKeyAliases(): array;

    /**
     * @param array<string, mixed>|object $data
     */
    public function setData(array|object $data): NamedEntityInterface {
        if (is_object($data)) {
            $data = (array) $data;
        }

        foreach (static::apiKeyAliases() as $apiKey => $property) {
            if (array_key_exists($apiKey, $data)) {
                $data[$property] = $data[$apiKey];
                unset($data[$apiKey]);
            }
        }

        return parent::setData($data);
    }

    /**
     * @return array<array-key, mixed>
     */
    protected function getArray(bool $asStringValues = false, bool $dateAsStringValues = true, string $dateFormat = DateTime::RFC3339_EXTENDED): array {
        $apiKeys = array_flip(static::apiKeyAliases());
        $result = [];
        foreach (parent::getArray($asStringValues, $dateAsStringValues, $dateFormat) as $key => $value) {
            $result[$apiKeys[$key] ?? $key] = $value;
        }

        return $result;
    }
}
