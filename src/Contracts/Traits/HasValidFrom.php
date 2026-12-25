<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HasValidFrom.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use DateTime;
use UnexpectedValueException;

/**
 * Historisierter Wert der Stammdaten: {value, valid_from}. Ohne oder mit unlesbarem
 * Datum bleibt der Wert erhalten; getPayloadErrors() nennt das verworfene Datum.
 */
trait HasValidFrom {
    use ParsesDates;

    protected ?DateTime $valid_from = null;

    private ?string $validFromError = null;

    public function getValidFrom(): ?DateTime {
        return $this->valid_from;
    }

    /**
     * @return array<string, string>
     */
    public function getPayloadErrors(bool $withUnknownFields = true): array {
        return $this->validFromError === null ? [] : ['valid_from' => $this->validFromError];
    }

    /**
     * @return array<array-key, mixed>
     */
    public function toArray(bool $fullEntity = false, string $dateFormat = 'Y-m-d'): array {
        if (!$fullEntity) {
            return parent::toArray();
        }

        $value = $this->getValue();

        return [
            'value' => $value instanceof NamedEntityInterface ? $value->toArray() : $value,
            'valid_from' => $this->valid_from?->format($dateFormat),
        ];
    }

    /**
     * Übernimmt valid_from aus der Eingabe und gibt den eigentlichen Wert zurück.
     */
    private function takeValidFrom(mixed $data): mixed {
        if (!is_array($data)) {
            return $data;
        }

        try {
            $this->valid_from = self::parseDate($data['valid_from'] ?? null);
        } catch (UnexpectedValueException $e) {
            $this->validFromError = $e->getMessage();
        }

        return $data['value'] ?? null;
    }
}
