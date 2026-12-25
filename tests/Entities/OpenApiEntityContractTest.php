<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiEntityContractTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Entities\ID;
use DateTime;
use Datev\Entities\Accounting\Banks\Bank;
use Datev\Entities\Payroll\Data\Individual\IndividualDatum;
use ERRORToolkit\LoggerRegistry;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionProperty;
use Tests\Support\OpenApiEntityMap;
use Throwable;

/**
 * Prüft alle Entities gegen ihr Schema: Kein Feld einer Antwort darf die Hydrierung abbrechen,
 * jeder Getter liest sein Feld, und jedes Feld geht in dem Format hinaus, das die Spec nennt.
 */
class OpenApiEntityContractTest extends TestCase {
    /** Wert, den außer Textfeldern kein Feld annimmt. */
    private const GARBAGE = 'kein gültiger Wert';

    /** Entities mit eigener Struktur statt eines Feldes je Spec-Feld; ihre Tests stehen in PayrollRecordsOfflineTest. */
    private const COMPOSED = [IndividualDatum::class];

    protected function setUp(): void {
        parent::setUp();
        // Jeder verworfene Wert wird geloggt; hier sind es Tausende.
        LoggerRegistry::setLogger(new NullLogger);
    }

    protected function tearDown(): void {
        LoggerRegistry::resetLogger();
        parent::tearDown();
    }

    /** datev-entities-01, -02, -06, -07, -11, -17 */
    public function test_missing_and_null_fields_never_break_an_entity(): void {
        $failures = [];
        foreach (OpenApiEntityMap::entities() as $entity) {
            $nulls = array_fill_keys(array_keys(OpenApiEntityMap::properties($entity)), null);
            foreach (['leer' => [], 'null' => $nulls, 'ohne Daten' => null] as $case => $payload) {
                $failures = [...$failures, ...$this->exercise($entity, $payload, $case)];
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-01, -03, -07: ein unpassender Wert kostet sein Feld, nicht die Antwort – und er wird gemeldet. */
    public function test_an_unusable_value_costs_only_its_field_and_is_reported(): void {
        $failures = [];
        foreach (array_diff(OpenApiEntityMap::entities(), self::COMPOSED) as $entity) {
            foreach (OpenApiEntityMap::properties($entity) as $name => $property) {
                $type = $property->getType();
                if (!$type instanceof ReflectionNamedType || in_array($type->getName(), ['string', 'mixed'], true)) {
                    continue;
                }
                // IDs und Listen nehmen jeden Text an; ob er gilt, sagt isValid().
                if (!$type->isBuiltin() && $type->getName() !== DateTime::class && !enum_exists($type->getName())) {
                    continue;
                }

                $label = OpenApiEntityMap::short($entity) . "::{$name}";
                $failures = [...$failures, ...$this->exercise($entity, [$name => self::GARBAGE], "{$name} unbrauchbar")];
                try {
                    $errors = (new $entity([$name => self::GARBAGE]))->getPayloadErrors();
                    if (!isset($errors[$name])) {
                        $failures[] = "{$label}: Wert still verworfen";
                    }
                } catch (Throwable $e) {
                    $failures[] = "{$label}: " . $e->getMessage();
                }
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-01 */
    public function test_only_fields_required_by_the_spec_are_not_nullable(): void {
        $failures = [];
        foreach (OpenApiEntityMap::entities() as $entity) {
            foreach (OpenApiEntityMap::properties($entity) as $name => $property) {
                if ($property->getType()?->allowsNull() ?? true) {
                    continue;
                }

                $fields = OpenApiEntityMap::fields()[$entity][$name] ?? [];
                $optional = array_filter($fields, static fn (array $field): bool => !$field['required'] || ($field['schema']['nullable'] ?? false) === true);
                if ($fields === [] || $optional !== []) {
                    $failures[] = OpenApiEntityMap::short($entity) . "::{$name}: " . ($fields === [] ? 'keiner Spec zugeordnet' : 'optional in ' . reset($optional)['source']);
                }
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-08 */
    public function test_getters_read_an_existing_property(): void {
        $failures = [];
        foreach (OpenApiEntityMap::entities() as $entity) {
            foreach ($this->getters($entity) as $method) {
                foreach ($this->propertiesReadBy($method) as $property) {
                    if (!property_exists($entity, $property)) {
                        $failures[] = OpenApiEntityMap::short($entity) . "::{$method->getName()}() liest {$property}";
                    }
                }
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-08, -10 */
    public function test_every_field_of_the_spec_has_a_getter(): void {
        $failures = [];
        foreach (OpenApiEntityMap::entities() as $entity) {
            $read = [];
            foreach ($this->getters($entity) as $method) {
                $read = [...$read, ...$this->propertiesReadBy($method)];
            }

            foreach (OpenApiEntityMap::properties($entity) as $name => $property) {
                if (!in_array($name, $read, true) && !$this->isDeprecated($property)) {
                    $failures[] = OpenApiEntityMap::short($entity) . "::{$name}";
                }
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-09 */
    public function test_every_field_of_the_spec_has_a_property(): void {
        $failures = [];
        foreach (OpenApiEntityMap::fields() as $entity => $fields) {
            foreach ($fields as $name => $sources) {
                if (!$sources[0]['exists'] && !in_array($entity, self::COMPOSED, true)) {
                    $failures[] = OpenApiEntityMap::short($entity) . "::{$name} ({$sources[0]['source']})";
                }
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-15 */
    public function test_fields_unknown_to_the_spec_are_marked_deprecated(): void {
        $failures = [];
        foreach (array_diff_key(OpenApiEntityMap::fields(), array_flip(self::COMPOSED)) as $entity => $fields) {
            foreach (OpenApiEntityMap::properties($entity) as $name => $property) {
                // Ein geerbtes Feld kann zu einem anderen Schema der Basisklasse gehören.
                if ($property->getDeclaringClass()->getName() === $entity && isset($fields[$name]) === $this->isDeprecated($property)) {
                    $failures[] = OpenApiEntityMap::short($entity) . "::{$name}: " . (isset($fields[$name]) ? 'steht in der Spec' : 'steht in keiner Spec');
                }
            }
        }

        $this->assertSame([], $failures);
    }

    /** datev-entities-04, -05 */
    public function test_dates_are_sent_in_the_format_of_the_spec(): void {
        $failures = [];
        foreach (OpenApiEntityMap::fields() as $entity => $fields) {
            foreach ($fields as $name => $sources) {
                if (!$sources[0]['exists'] || !$this->holds($entity, $name, DateTime::class)) {
                    continue;
                }

                // Einige Felder heißen in zwei Diensten gleich und tragen verschiedene Formate: eines davon muss passen.
                $accepted = array_merge(...array_map($this->dateFormats(...), $sources));
                $actual = (new $entity([$name => '2026-02-01']))->toArray()[$sources[0]['json']] ?? null;
                if ($accepted !== [] && !in_array($actual, $accepted, true)) {
                    $failures[] = OpenApiEntityMap::short($entity) . "::{$name}: " . implode(' oder ', array_unique($accepted)) . ' erwartet, ' . json_encode($actual) . " gesendet ({$sources[0]['source']})";
                }
            }
        }

        $this->assertSame([], array_values(array_unique($failures)));
    }

    /** datev-entities-12 */
    public function test_ids_from_the_spec_are_valid(): void {
        $failures = [];
        foreach (OpenApiEntityMap::fields() as $entity => $fields) {
            foreach ($fields as $name => $sources) {
                if (!$sources[0]['exists'] || !$this->holds($entity, $name, ID::class) || [$entity, $name] === [Bank::class, 'country_code']) {
                    // Das Beispiel der Spec für den Ländercode der Bank ist eine Währung ("EUR").
                    continue;
                }

                foreach ($sources as $field) {
                    $type = $field['schema']['type'] ?? '';
                    $example = $field['schema']['example'] ?? match ($type) {
                        'integer' => 7,
                        'string' => ($field['schema']['format'] ?? '') === 'uuid' ? '9351B0E3-E96B-4BB0-B94E-018B13D1DB28' : null,
                        default => null,
                    };
                    if (!is_scalar($example)) {
                        continue;
                    }
                    // Client Master Data schreibt Beispiel-GUIDs mit Buchstaben, die keine Hexziffern sind.
                    if (is_string($example) && preg_match('/^[0-9a-z]{8}(-[0-9a-z]{4}){3}-[0-9a-z]{12}$/i', $example) === 1) {
                        $example = (string) preg_replace('/[g-z]/i', 'a', $example);
                    }

                    $id = (new ReflectionProperty($entity, $name))->getValue(new $entity([$name => $example]));
                    if (!$id instanceof ID || !$id->isValid()) {
                        $failures[] = OpenApiEntityMap::short($entity) . "::{$name}: " . json_encode($example) . " ({$field['source']})";
                    }
                }
            }
        }

        $this->assertSame([], array_values(array_unique($failures)));
    }

    /** datev-entities-03, -16 */
    public function test_limits_match_the_spec(): void {
        $keywords = ['min' => 'minimum', 'max' => 'maximum', 'minLength' => 'minLength', 'maxLength' => 'maxLength'];
        $checked = [];
        foreach (OpenApiEntityMap::entities() as $entity) {
            $limits = (new ReflectionClass($entity))->getConstant('LIMITS');
            if (!is_array($limits) || $limits === [] || !str_starts_with(OpenApiEntityMap::short($entity), 'Accounting')) {
                continue;
            }

            $documented = [];
            foreach (OpenApiEntityMap::fields()[$entity] as $name => $sources) {
                foreach ($keywords as $key => $keyword) {
                    if (isset($sources[0]['schema'][$keyword]) && (($sources[0]['schema']['type'] ?? '') !== 'number' || !str_contains($key, 'Length'))) {
                        $documented["{$name}.{$key}"] = $sources[0]['schema'][$keyword];
                    }
                }
            }

            $implemented = [];
            foreach ($limits as $name => $limit) {
                foreach (array_intersect_key($limit, $keywords) as $key => $value) {
                    $implemented["{$name}.{$key}"] = $value;
                }
            }

            ksort($documented);
            ksort($implemented);
            $this->assertEquals($documented, $implemented, OpenApiEntityMap::short($entity));
            $checked[] = OpenApiEntityMap::short($entity);
        }

        $this->assertContains('Accounting\Records\Record', $checked);
    }

    /**
     * Ruft jeden Getter und jede Ausgabe auf.
     *
     * @param class-string<NamedEntity> $entity
     * @param array<string, mixed>|null $payload
     * @return list<string>
     */
    private function exercise(string $entity, ?array $payload, string $case): array {
        $label = OpenApiEntityMap::short($entity) . " ({$case})";
        try {
            $object = new $entity($payload);
        } catch (Throwable $e) {
            return ["{$label}: " . $e::class . ' ' . $e->getMessage()];
        }

        $failures = [];
        $calls = ['toArray' => $object->toArray(...), 'toJson' => $object->toJson(...), 'isValid' => $object->isValid(...)];
        foreach ($this->getters($entity) as $method) {
            $calls[$method->getName()] = static fn (): mixed => $method->invoke($object);
        }
        foreach ($calls as $name => $call) {
            try {
                $call();
            } catch (Throwable $e) {
                $failures[] = "{$label}::{$name}(): " . $e->getMessage();
            }
        }

        if (array_filter($payload ?? []) === [] && $failures === [] && $object->toArray() !== []) {
            $failures[] = "{$label}: erfindet " . $object->toJson();
        }

        return $failures;
    }

    /**
     * Schreibweisen des 1. Februar 2026, die zum Schema passen.
     *
     * @param array{schema: array<string, mixed>, ...} $field
     * @return list<string>
     */
    private function dateFormats(array $field): array {
        $format = $field['schema']['format'] ?? '';
        $pattern = $field['schema']['pattern'] ?? '';
        $example = $field['schema']['example'] ?? '';

        return match (true) {
            str_contains($pattern, '^\d{4}-\d{2}$') => ['2026-02'],
            $format === 'date', str_contains($pattern, '\d{4}-\d{2}-\d{2}$') => ['2026-02-01'],
            !in_array($format, ['date-time', 'dateTime'], true) => [],
            // Document Management nennt Zeitpunkte teils ohne Zeitzone.
            is_string($example) && preg_match('/T[\d:.]+$/', $example) === 1 => ['2026-02-01T00:00:00', '2026-02-01T00:00:00.000+01:00'],
            default => ['2026-02-01T00:00:00.000+01:00'],
        };
    }

    /**
     * Öffentliche, parameterlose Methoden der Entity und ihrer SDK-Basisklassen.
     *
     * @param class-string $entity
     * @return list<ReflectionMethod>
     */
    private function getters(string $entity): array {
        return array_values(array_filter(
            (new ReflectionClass($entity))->getMethods(ReflectionMethod::IS_PUBLIC),
            static fn (ReflectionMethod $method): bool => !$method->isStatic() && $method->getNumberOfParameters() === 0
                && str_starts_with($method->getDeclaringClass()->getName(), 'Datev\\Entities\\')
                && preg_match('/^(get|is|has|are)[A-Z0-9]/', $method->getName()) === 1
        ));
    }

    /**
     * @return list<string>
     */
    private function propertiesReadBy(ReflectionMethod $method): array {
        $lines = file((string) $method->getFileName()) ?: [];
        $body = implode('', array_slice($lines, $method->getStartLine() - 1, $method->getEndLine() - $method->getStartLine() + 1));
        preg_match_all('/\$this->(\w+)(?!\w|\()/', $body, $matches);

        return $matches[1];
    }

    private function isDeprecated(ReflectionProperty $property): bool {
        return str_contains((string) $property->getDocComment(), '@deprecated');
    }

    /**
     * @param class-string $entity
     * @param class-string $class
     */
    private function holds(string $entity, string $name, string $class): bool {
        $type = (new ReflectionProperty($entity, $name))->getType();

        return $type instanceof ReflectionNamedType && is_a($type->getName(), $class, true);
    }
}
