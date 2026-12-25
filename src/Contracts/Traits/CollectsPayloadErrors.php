<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CollectsPayloadErrors.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use APIToolkit\Contracts\Interfaces\NamedValuesInterface;
use Datev\Contracts\Interfaces\PayloadInterface;

/**
 * Sammelt getPayloadErrors() aus verschachtelten Entities und Listen.
 */
trait CollectsPayloadErrors {
    /**
     * @param string $path Pfad von $value, leer für die Entity selbst
     * @return array<string, string> Feldpfad => Grund
     */
    private static function collectPayloadErrors(string $path, mixed $value, bool $withUnknownFields = true): array {
        if ($value instanceof PayloadInterface) {
            $prefix = $path === '' ? '' : "{$path}.";
            $errors = [];
            foreach ($value->getPayloadErrors($withUnknownFields) as $field => $reason) {
                $errors[$prefix . $field] = $reason;
            }

            return $errors;
        }

        if ($value instanceof NamedValuesInterface) {
            $value = $value->getValues();
        }

        $errors = [];
        if (is_array($value)) {
            foreach ($value as $index => $item) {
                $errors += self::collectPayloadErrors("{$path}[{$index}]", $item, $withUnknownFields);
            }
        }

        return $errors;
    }
}
