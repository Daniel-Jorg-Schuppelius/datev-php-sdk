<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DateOnlyFormat.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use DateTimeInterface;

/**
 * Für Specs ohne Zeitpunkte (Lohn, Stammdaten: nur format date): Tage gehen als
 * yyyy-mm-dd hinaus, Monatsfelder (Pattern ^\d{4}-\d{2}$) als yyyy-mm. RFC3339 mit
 * Zeitzone könnte serverseitig auf den Vortag fallen.
 */
trait DateOnlyFormat {
    /**
     * @return array<string, mixed>
     */
    protected function getArray(bool $asStringValues = false, bool $dateAsStringValues = true, string $dateFormat = 'Y-m-d'): array {
        return parent::getArray($asStringValues, $dateAsStringValues, $dateFormat);
    }

    /**
     * @param array<string, mixed> $property
     * @return array<string, mixed>
     */
    protected function makeArray(string $key, array $property, bool $asStringValues, bool $dateAsStringValues, string $dateFormat): array {
        if ($dateAsStringValues && $property['value'] instanceof DateTimeInterface && in_array($key, $this->monthFields(), true)) {
            return [$key => $property['value']->format('Y-m')];
        }

        return parent::makeArray($key, $property, $asStringValues, $dateAsStringValues, $dateFormat);
    }

    /**
     * @return list<string>
     */
    protected function monthFields(): array {
        return [];
    }
}
