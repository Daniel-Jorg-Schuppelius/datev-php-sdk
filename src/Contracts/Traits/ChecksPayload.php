<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ChecksPayload.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use InvalidArgumentException;

/**
 * Anfragekörper aus Entities, ohne dass eine Eingabe unterwegs verloren geht.
 */
trait ChecksPayload {
    use CollectsPayloadErrors;

    /**
     * toArray() lässt aus, was die Entity nicht übernehmen konnte: eine Buchung ohne Kennzeichen
     * oder Betrag ginge sonst unbemerkt hinaus.
     *
     * @return array<array-key, mixed>
     * @throws InvalidArgumentException nennt jedes betroffene Feld
     */
    protected static function payload(NamedEntityInterface $entity): array {
        $errors = self::collectPayloadErrors('', $entity);
        if ($errors !== []) {
            $reasons = array_map(static fn (string $field, string $reason): string => "{$field}: {$reason}", array_keys($errors), $errors);

            throw new InvalidArgumentException($entity::class . ' wird nicht gesendet: ' . implode('; ', $reasons));
        }

        return $entity->toArray();
    }
}
