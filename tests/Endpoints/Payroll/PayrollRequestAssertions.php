<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PayrollRequestAssertions.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Tests\Mocks\MockClient;

/**
 * Prüfungen auf den aufgezeichneten Request; die nutzende Klasse nennt BASE und QUERY.
 */
trait PayrollRequestAssertions {
    /**
     * @return array<string, mixed>
     */
    private function onlyRequest(MockClient $client, string $method, string $path): array {
        $requests = $client->getRecordedRequests();
        $this->assertCount(1, $requests);
        $this->assertSame($method, $requests[0]['method']);
        $this->assertSame(self::BASE . $path . self::QUERY, $requests[0]['uri']);

        return $requests[0];
    }

    /**
     * toArray() folgt der Reihenfolge der Properties, nicht der Eingabe.
     *
     * @param array<int|string, mixed> $expected
     */
    private function assertSameFields(array $expected, mixed $actual): void {
        $this->assertIsArray($actual);
        $this->assertSame(self::sorted($expected), self::sorted($actual));
    }

    /**
     * @param array<int|string, mixed> $values
     * @return array<int|string, mixed>
     */
    private static function sorted(array $values): array {
        ksort($values);

        return array_map(static fn (mixed $value): mixed => is_array($value) ? self::sorted($value) : $value, $values);
    }
}
