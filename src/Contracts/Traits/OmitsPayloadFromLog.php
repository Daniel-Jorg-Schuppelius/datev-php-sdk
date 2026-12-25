<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OmitsPayloadFromLog.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Traits;

use Psr\Http\Message\StreamInterface;

/**
 * Hält Nutzdaten aus dem Debug-Log der Clients: Lohn-, Buchungs- und Belegdaten sind
 * personenbezogen, Dateien füllen das Log. Es nennt nur Feldnamen und Größe; Header und
 * Abfrageparameter bleiben lesbar.
 */
trait OmitsPayloadFromLog {
    /**
     * @param array<string, mixed> $options
     * @param array<int, string> $extraSensitiveHeaders
     * @return array<string, mixed>
     */
    protected function sanitizeOptionsForLog(array $options, array $extraSensitiveHeaders = []): array {
        $log = parent::sanitizeOptionsForLog($options, $extraSensitiveHeaders);

        if (array_key_exists('json', $options)) {
            $log['json'] = self::describePayload($options['json']);
        }

        foreach (is_array($options['multipart'] ?? null) ? $options['multipart'] : [] as $index => $part) {
            if (is_array($part) && array_key_exists('contents', $part)) {
                $log['multipart'][$index]['contents'] = self::describeContents($part['contents']);
            }
        }

        if (($options['body'] ?? null) instanceof StreamInterface) {
            $log['body'] = self::describeContents($options['body']);
        }

        return $log;
    }

    private static function describePayload(mixed $payload): string {
        if (!is_array($payload)) {
            return '[' . get_debug_type($payload) . ']';
        }

        if (array_is_list($payload)) {
            $first = $payload[0] ?? null;

            return '[list of ' . count($payload) . (is_array($first) ? ', fields: ' . implode(', ', array_keys($first)) : '') . ']';
        }

        return '[fields: ' . implode(', ', array_keys($payload)) . ']';
    }

    private static function describeContents(mixed $contents): string {
        return match (true) {
            is_string($contents) => '[' . strlen($contents) . ' bytes]',
            $contents instanceof StreamInterface => '[stream, ' . ($contents->getSize() ?? 'unknown') . ' bytes]',
            default => '[' . get_debug_type($contents) . ']',
        };
    }
}
