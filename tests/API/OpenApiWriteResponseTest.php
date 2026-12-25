<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiWriteResponseTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\API;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\OpenApiProbe;

/**
 * Beantwortet jede schreibende Operation der Endpunkte mit jedem Erfolgsstatus, den die Spec nennt.
 * Ein Erfolg, der als Ausnahme endet, führt zum zweiten Versuch und damit zur Doppelanlage.
 */
final class OpenApiWriteResponseTest extends TestCase {
    /**
     * @return array<string, array{0: string}>
     */
    public static function kinds(): array {
        return ['Desktop' => ['Desktop'], 'Online' => ['Online']];
    }

    #[DataProvider('kinds')]
    public function test_documented_success_never_ends_as_exception(string $kind): void {
        $violations = [];
        foreach (OpenApiProbe::replayWrites($kind) as $replay) {
            if ($replay['error'] !== null) {
                $violations[] = "{$replay['operation']}: {$replay['method']} {$replay['path']} {$replay['code']} → " . $replay['error']::class . ': ' . $replay['error']->getMessage();
            }
        }

        $this->assertSame([], $violations, 'Dokumentierter Erfolg endet als Ausnahme.');
    }

    #[DataProvider('kinds')]
    public function test_documented_success_is_reported_as_success(string $kind): void {
        $violations = [];
        foreach (OpenApiProbe::replayWrites($kind) as $replay) {
            $where = "{$replay['operation']}: {$replay['method']} {$replay['path']} {$replay['code']}";
            if ($replay['error'] !== null) {
                continue;
            }
            if ($replay['returnType'] === 'bool' && $replay['result'] !== true) {
                $violations[] = "{$where} liefert false";
            }
            if ($replay['returnType'] === 'string' && $replay['id'] !== null && $replay['result'] !== $replay['id']) {
                $violations[] = "{$where} liefert nicht die ID aus dem Header: " . var_export($replay['result'], true);
            }
        }

        $this->assertSame([], $violations, 'Dokumentierter Erfolg wird nicht als Erfolg gemeldet.');
    }
}
