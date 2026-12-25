<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ParsesDates.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use DateTime;
use DateTimeInterface;
use UnexpectedValueException;

/**
 * Liest nur die Datumsformate der DATEV-Specs: ISO 8601 (Monat, Tag, Zeitpunkt) und
 * TT.MM.JJJJ mit optionaler Uhrzeit (Order Management, Client Master Data). new DateTime()
 * allein macht aus '' den aktuellen Zeitpunkt, versteht „next monday“ und liest 03/04/2026
 * amerikanisch.
 */
trait ParsesDates {
    private const ISO_PATTERN = '/^(\d{4})-(\d{2})(?:-(\d{2})(?:[T ]' . self::TIME_PATTERN . '(?:Z|[+-]\d{2}:?\d{2})?)?)?$/';

    private const GERMAN_PATTERN = '/^(\d{2})\.(\d{2})\.(\d{4})(?: ' . self::TIME_PATTERN . ')?$/';

    private const TIME_PATTERN = '(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d(?:\.\d+)?)?';

    /**
     * @throws UnexpectedValueException wenn der Wert kein Datum in einem bekannten Format ist
     */
    protected static function parseDate(mixed $value): ?DateTime {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return DateTime::createFromInterface($value);
        }

        $text = is_string($value) ? trim($value) : '';
        $exists = match (true) {
            preg_match(self::ISO_PATTERN, $text, $match) === 1 => checkdate((int) $match[2], (int) ($match[3] ?? 1), (int) $match[1]),
            preg_match(self::GERMAN_PATTERN, $text, $match) === 1 => checkdate((int) $match[2], (int) $match[1], (int) $match[3]),
            default => throw new UnexpectedValueException('kein Datum im Format JJJJ-MM-TT, JJJJ-MM-TTThh:mm:ss oder TT.MM.JJJJ'),
        };
        if (!$exists) {
            throw new UnexpectedValueException('Datum gibt es im Kalender nicht');
        }

        return new DateTime($text);
    }

    /**
     * true, wenn die Eingabe keine Zeitzone nennt, also eine Ortszeit meint.
     */
    protected static function isLocalDate(mixed $value): bool {
        return is_string($value) && preg_match('/(?:Z|:\d{2}(?:\.\d+)?[+-]\d{2}:?\d{2})$/', trim($value)) !== 1;
    }
}
