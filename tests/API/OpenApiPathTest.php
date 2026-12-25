<?php
/*
 * Created on   : Wed Nov 11 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiPathTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\API;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\{OpenApiCoverage, OpenApiProbe};

/**
 * Jeder Pfad, den ein Endpunkt baut, muss in der mitgelieferten Spec stehen und
 * den deklarierten endpointSuffix enthalten.
 */
final class OpenApiPathTest extends TestCase {
    /**
     * Methoden, deren Operation die Spec nicht kennt; sie sind @deprecated und bleiben
     * aus Kompatibilitätsgründen. Ein Eintrag ohne Wirkung lässt den Test scheitern.
     */
    private const WITHOUT_SPEC_OPERATION = [
        'Accounting\CostAccountingRecordsEndpoint::get' => 'Spec kennt nur Liste und POST.',
        'Accounting\CostAccountingRecordsEndpoint::getById' => 'Spec kennt nur Liste und POST.',
        'ClientMasterData\ClientCategoriesEndpoint::get' => 'Spec kennt keinen Einzelabruf.',
        'Law\CausesEndpoint::get' => 'Spec kennt nur die Liste.',
        'Law\CustomFieldsEndpoint::get' => 'Spec kennt nur die Liste.',
        'Law\LevelsOfJurisdictionEndpoint::get' => 'Spec kennt nur die Liste.',
        'Law\SecurityZonesEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\ChargeRatesEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\ChargeRatesEndpoint::getForEmployee' => 'Spec kennt nur die Liste.',
        'OrderManagement\ClientsEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\ClientsEndpoint::getByGuid' => 'Spec kennt nur die Liste.',
        'OrderManagement\CostCentersEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\EmployeeCapacitiesEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\EmployeesCostRateEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\EmployeesEndpoint::get' => 'Ressource fehlt in Order Management 1.4.9.',
        'OrderManagement\EmployeesEndpoint::search' => 'Ressource fehlt in Order Management 1.4.9.',
        'OrderManagement\EmployeesQualificationEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\EmployeesWithGroupEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\ExpensePostingsEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\FeePlansEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\FeesEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\MonthlyValuesEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\OrderTypesEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\SelfClientsEndpoint::get' => 'Spec kennt nur die Liste.',
        'OrderManagement\SubordersEndpoint::getByOrderIdAndSuborderId' => 'Spec kennt für Teilaufträge nur PUT.',
        'Payroll\GrossPaymentsEndpoint::get' => 'Einzelabruf gibt es nur je Mitarbeiter.',
        'Payroll\HourlyWagesEndpoint::get' => 'Einzelabruf gibt es nur je Mitarbeiter.',
        'Payroll\VocationalTrainingsEndpoint::get' => 'Einzelabruf gibt es nur je Mitarbeiter.',
        'PublicSector\ConsumptionsEndpoint::get' => 'Spec kennt nur die Liste.',
        'PublicSector\ConsumptionsEndpoint::getById' => 'Spec kennt nur die Liste.',
        'PublicSector\DuesEndpoint::get' => 'Spec kennt nur die Liste.',
        'PublicSector\MeterReadingsEndpoint::create' => 'Spec kennt für meterreadings nur GET.',
    ];

    /**
     * PUTs, deren Erfolgsstatus es nicht verrät: Die Spec vergibt die Nummer einer Kostensequenz nur einmal
     * ("cannot be created when already assigned"); das Finalisieren eines DXSO-Jobs startet die Verarbeitung; die Aktionen von SmartTransfer (PUT /Documents/{id}/…)
     * stoßen einen Vorgang an und stehen im Test selbst.
     */
    private const NOT_REPEATABLE = [
        'PUT /clients/{client-id}/fiscal-years/{fiscal-year-id}/cost-systems/{cost-system-id}/cost-sequences/{cost-sequence-id}',
        'PUT /clients/{client-id}/dxso-jobs/{job-id}',
    ];

    /**
     * @return array<string, array{0: string}>
     */
    public static function kinds(): array {
        return ['Desktop' => ['Desktop'], 'Online' => ['Online']];
    }

    #[DataProvider('kinds')]
    public function test_every_request_path_exists_in_the_openapi_spec(string $kind): void {
        $calls = OpenApiProbe::calls($kind);
        $this->assertNotEmpty($calls);

        $violations = [];
        foreach ($calls as $call) {
            if ($call['variant']) {
                continue;
            }
            if ($call['template'] === null && !isset(self::WITHOUT_SPEC_OPERATION[$call['operation']])) {
                $violations[] = "{$call['operation']}: {$call['method']} {$call['path']}";
            }
        }

        $this->assertSame([], array_values(array_unique($violations)), "Pfade ohne Gegenstück in docs/OpenAPI/{$kind}.");
    }

    /**
     * Nur Desktop: dort hängt jeder Endpunkt den Suffix selbst an, die Online-Basis tut es immer.
     */
    public function test_declared_suffix_is_part_of_every_request_path(): void {
        $violations = [];
        foreach (OpenApiProbe::calls('Desktop') as $call) {
            if ($call['variant'] || $call['suffix'] === '' || isset(self::WITHOUT_SPEC_OPERATION[$call['operation']])) {
                continue;
            }

            if (!str_contains('/' . $call['path'] . '/', "/{$call['suffix']}/")) {
                $violations[] = "{$call['operation']}: {$call['method']} {$call['path']} (Suffix '{$call['suffix']}')";
            }
        }

        $this->assertSame([], array_values(array_unique($violations)), 'Der deklarierte endpointSuffix fehlt im Pfad.');
    }

    /**
     * Ein POST legt an oder ändert, außer er sucht; das Toolkit wiederholt ihn nur auf
     * ausdrücklichen Wunsch. Jeder POST sagt es selbst, damit ein client-weites Opt-in
     * keine Doppelbuchung erzeugt.
     */
    #[DataProvider('kinds')]
    public function test_every_post_decides_about_retries(string $kind): void {
        $undecided = [];
        foreach (OpenApiProbe::calls($kind) as $call) {
            if ($call['method'] === 'POST' && !is_bool($call['retry'])) {
                $undecided[] = "{$call['operation']}: POST {$call['path']}";
            }
        }

        $this->assertSame([], array_values(array_unique($undecided)), "POST ohne 'retry_non_idempotent'.");
    }

    /**
     * PUT und DELETE wiederholt der Client nach einem Verbindungsabbruch von selbst. Antwortet DATEV laut
     * Spec mit 201 oder 202, legt der Aufruf etwas an oder startet einen Job; ein zweiter Versuch täte es
     * noch einmal oder endete als Konflikt, obwohl der erste gewirkt hat.
     */
    #[DataProvider('kinds')]
    public function test_creating_puts_and_deletes_are_not_repeated(string $kind): void {
        $checked = 0;
        $repeated = [];
        foreach (OpenApiProbe::calls($kind) as $call) {
            if (!in_array($call['method'], ['PUT', 'DELETE'], true) || $call['template'] === null) {
                continue;
            }

            $where = "{$call['method']} {$call['template']['path']}";
            $creates = array_intersect(['201', '202'], array_map('strval', array_keys($call['template']['operation']['responses']))) !== [];
            if (!$creates && !in_array($where, self::NOT_REPEATABLE, true) && !str_starts_with($where, 'PUT /Documents/{id}/')) {
                continue;
            }

            $checked++;
            // Auch ein client-weites Opt-in für POST (setRetryNonIdempotent) darf sie nicht wiederholen.
            if ($call['idempotent'] !== false || $call['retry'] !== false) {
                $repeated[] = "{$call['operation']}: {$where}";
            }
        }

        $this->assertGreaterThan(0, $checked);
        $this->assertSame([], array_values(array_unique($repeated)), "PUT/DELETE ohne 'idempotent' => false und 'retry_non_idempotent' => false.");
    }

    /**
     * Liefert eine Operation kein JSON, muss der Aufruf den Typ anfordern: Der Client fragt sonst JSON an (406).
     */
    #[DataProvider('kinds')]
    public function test_non_json_responses_are_requested_with_a_matching_accept_header(string $kind): void {
        $checked = 0;
        $violations = [];
        foreach (OpenApiProbe::calls($kind) as $call) {
            $response = $call['template']['operation']['responses']['200'] ?? null;
            if ($call['method'] !== 'GET' || $call['template'] === null || !is_array($response)) {
                continue;
            }

            $types = array_map('strval', array_keys(OpenApiProbe::resolve($call['template']['spec'], $response)['content'] ?? []));
            if ($types === [] || preg_grep('/json|^\*\/\*/', $types) !== []) {
                continue;
            }

            $checked++;
            if ($call['accept'] !== '*/*' && preg_grep('/^' . preg_quote(explode(',', $call['accept'])[0], '/') . '/i', $types) === []) {
                $violations[] = "{$call['operation']}: Accept {$call['accept']}, Spec " . implode(', ', $types);
            }
        }

        $this->assertGreaterThan(0, $checked);
        $this->assertSame([], array_values(array_unique($violations)));
    }

    /**
     * Eine ID ist genau ein Pfadsegment: "5/../../users" oder "5?force=1" darf keine andere Ressource treffen.
     */
    #[DataProvider('kinds')]
    public function test_ids_stay_one_path_segment(string $kind): void {
        $expected = [];
        foreach (OpenApiProbe::calls($kind) as $call) {
            if (!$call['variant'] && $call['template'] !== null) {
                $expected[$call['operation']][] = $call['template']['path'];
            }
        }

        $hit = 0;
        $violations = [];
        foreach (OpenApiProbe::requestsWithId($kind, 'a-b/c?d#e') as $request) {
            $hit += str_contains($request['uri'], 'a-b%2Fc%3Fd%23e') ? 1 : 0;
            if (isset($expected[$request['operation']]) && !in_array($request['template'], $expected[$request['operation']], true)) {
                $violations[] = "{$request['operation']}: {$request['uri']}";
            }
        }

        $this->assertGreaterThan(30, $hit);
        $this->assertSame([], $violations, 'Eine ID verlässt ihr Pfadsegment.');
    }

    /**
     * Ohne Mandant, Mitarbeiter oder Dokument darf kein Request mit erfundener GUID entstehen; DATEV
     * antwortete darauf mit 404 statt den Aufrufer auf die fehlende ID hinzuweisen.
     */
    #[DataProvider('kinds')]
    public function test_a_missing_parent_id_is_never_invented(string $kind): void {
        $violations = [];
        foreach (OpenApiProbe::calls($kind) as $call) {
            preg_match_all('/[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}/i', $call['path'], $matches);
            if ($call['mode'] === 'without-setters' && array_diff($matches[0], [OpenApiProbe::UUID]) !== []) {
                $violations[] = "{$call['operation']}: {$call['method']} {$call['path']}";
            }
        }

        $this->assertSame([], array_values(array_unique($violations)));
    }

    /**
     * Leere IDs und Punktsegmente lassen sich nicht kodieren; der Aufruf bricht vor dem Request ab.
     */
    #[DataProvider('kinds')]
    public function test_dot_segments_never_reach_a_path(string $kind): void {
        $violations = [];
        foreach (OpenApiProbe::requestsWithId($kind, '..') as $request) {
            if (preg_match('#(^|/)\.\.(/|$)#', (string) preg_replace('/[?#].*$/', '', $request['uri'])) === 1) {
                $violations[] = "{$request['operation']}: {$request['uri']}";
            }
        }

        $this->assertSame([], $violations);
    }

    public function test_exceptions_still_apply(): void {
        $offSpec = [];
        foreach (OpenApiProbe::calls('Desktop') as $call) {
            if (!$call['variant'] && $call['template'] === null) {
                $offSpec[$call['operation']] = true;
            }
        }

        $this->assertSame([], array_keys(array_diff_key(self::WITHOUT_SPEC_OPERATION, $offSpec)), 'Ausnahmen ohne Wirkung: Eintrag entfernen.');
    }

    /**
     * Gegenrichtung: Jede Operation der Spezifikationen braucht einen Weg im SDK.
     * Was noch fehlt, steht in baselines/missing-operations.php; die Liste darf nur schrumpfen.
     */
    public function test_every_spec_operation_is_reachable_through_the_sdk(): void {
        $missing = array_diff_key(OpenApiCoverage::specOperations(), OpenApiCoverage::coveredOperations(), self::baseline());

        $this->assertSame([], array_keys($missing), 'Operationen ohne Methode im SDK.');
    }

    public function test_missing_operations_baseline_only_shrinks(): void {
        $stale = array_intersect_key(self::baseline(), OpenApiCoverage::coveredOperations() + array_diff_key(self::baseline(), OpenApiCoverage::specOperations()));

        $this->assertSame([], array_keys($stale), 'Eintrag in baselines/missing-operations.php ist erledigt oder unbekannt: entfernen.');
    }

    /**
     * @return array<string, string>
     */
    private static function baseline(): array {
        return require __DIR__ . '/baselines/missing-operations.php';
    }
}
