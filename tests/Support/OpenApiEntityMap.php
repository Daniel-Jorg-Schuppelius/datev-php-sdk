<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiEntityMap.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Support;

use APIToolkit\Contracts\Abstracts\{NamedEntity, NamedValues};
use Datev\Contracts\Abstracts\NamedEntity as SdkEntity;
use Datev\Entities;
use LogicException;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionProperty;
use ReflectionUnionType;
use Tests\Entities\OpenApiSchemaCoverageTest;

/**
 * Ordnet jeder Entity die Schemas der OpenAPI-Dateien zu, aus denen sie gelesen oder in die sie
 * geschrieben wird: Antworten und Anfragen aller Endpunkte, dazu Schemas, die nur eingebettet
 * oder über eigene Hüllen erreichbar sind. Verschachtelte Objekte und Listen laufen mit.
 *
 * @phpstan-type SpecField array{json: string, exists: bool, required: bool, source: string, schema: array<string, mixed>, spec: array<string, mixed>}
 */
final class OpenApiEntityMap {
    /** Schemas, die weder Rückgabe- noch Parametertyp verrät (Domäne wie OpenApiSpecs::forDomain()). */
    private const FURTHER_SCHEMAS = [
        ['Accounting', 'schema_internal-cost-services', Entities\Accounting\InternalCostServices\InternalCostService::class],
        ['ClientMasterData', 'Error', Entities\Common\Errors\Error::class],
        ['DocumentManagement', 'DocumentFile', Entities\DocumentManagement\Documents\Files\DocumentFile::class],
        ['DocumentManagement', 'DocumentPropertyTemplates', Entities\DocumentManagement\Documents\PropertyTemplates\DocumentPropertyTemplate::class],
        ['DocumentManagement', 'StructureItemUpdate', Entities\DocumentManagement\StructureItems\Updates\StructureItemUpdate::class],
        ['DocumentManagement', 'State', Entities\DocumentManagement\States\State::class],
        ['Law', 'Taxable-Expense', Entities\Law\Expenses\Expense::class],
        ['Law', 'Time-Expense', Entities\Law\Expenses\Expense::class],
        ['Law', 'Own-Expense', Entities\Law\Expenses\Expense::class],
        ['Law', 'Contingency-Fee-By-File', Entities\Law\ContingencyFees\ContingencyFee::class],
        ['Law', 'Contingency-Fee-By-Client', Entities\Law\ContingencyFees\ContingencyFee::class],
        ['Payroll', 'Expanded-client', Entities\Payroll\Clients\Client::class],
        ['Payroll', 'Expanded-employee', Entities\Payroll\Employees\Employee::class],
        ['IdentityAndAccessManagement', 'scim_schema', Entities\IdentityAndAccessManagement\Schemas\ScimSchema::class],
        ['AccountingDataExchange', 'AccountPosting', Entities\Online\AccountingDataExchange\AccountPostings\AccountPosting::class],
        ['AccountingDataExchange', 'OpenItem', Entities\Online\AccountingDataExchange\OpenItems\OpenItem::class],
        ['AccountingDataExchange', 'ProblemDetail', Entities\Online\Common\Errors\ProblemDetail::class],
        ['TraffiqxInvoice', 'ProblemDetails', Entities\Online\Common\Errors\ProblemDetail::class],
        ['SmartTransferInbound', 'ProblemDetails', Entities\Online\Common\Errors\ProblemDetail::class],
        ['PropertyTaxFiles', 'ProblemDetails', Entities\Online\Common\Errors\ProblemDetail::class],
        ['PropertyTaxFiles', 'Metadata', Entities\Online\PropertyTaxFiles\Files\FileMetadata::class],
        ['HrDocuments', 'ClientsResponse', Entities\Online\HrDocuments\Clients\ClientsResponse::class],
        ['HrEau', 'ClientID', Entities\Online\HrEau\Clients\ClientId::class],
        ['MasterClients', 'RelationTarget', Entities\Online\MasterClients\RelationTargets\RelationTarget::class],
        ['MyTaxIncomeTaxDocuments', 'IncomeTaxMetadataUpload', Entities\Online\MyTaxIncomeTaxDocuments\Documents\IncomeTaxMetadataUpload::class],
        ['TraffiqxInvoice', 'DeliveryParameter', Entities\Online\TraffiqxInvoice\Outbox\DeliveryParameter::class],
    ];

    /** @var array<class-string<NamedEntity>, array<string, list<SpecField>>> */
    private static array $fields = [];

    /** @var array<string, true> */
    private static array $visited = [];

    /**
     * Je Entity und Property alle Beschreibungen der Spec. Kennt die Entity ein Feld nicht
     * (exists = false), steht es unter seinem JSON-Namen.
     *
     * @return array<class-string<NamedEntity>, array<string, list<SpecField>>>
     */
    public static function fields(): array {
        if (self::$fields !== []) {
            return self::$fields;
        }

        foreach (['Desktop', 'Online'] as $kind) {
            foreach (OpenApiProbe::calls($kind) as $call) {
                if ($call['template'] !== null) {
                    self::addResponse($call['returns'], $call['template']);
                    self::addRequest("Datev\\API\\{$kind}\\Endpoints\\" . $call['operation'], $call['template']);
                }
            }
        }

        foreach ([...array_values(OpenApiSchemaCoverageTest::schemas()), ...self::FURTHER_SCHEMAS] as [$domain, $schema, $entity]) {
            $spec = OpenApiSpecs::load(OpenApiSpecs::forDomain($domain)) ?? [];
            $prefix = isset($spec['components']) ? '#/components/schemas/' : '#/definitions/';
            self::collect($entity, $spec, ['$ref' => $prefix . $schema], "{$domain}: {$schema}");
        }

        return self::$fields;
    }

    /**
     * Alle konkreten Entity-Klassen unter src/Entities; jede baut auf der Basisklasse des SDKs auf.
     *
     * @return list<class-string<SdkEntity>>
     */
    public static function entities(): array {
        $root = dirname(__DIR__, 2) . '/src/Entities';
        $entities = [];
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $class = 'Datev\\Entities\\' . str_replace(['/', '.php'], ['\\', ''], substr($file->getPathname(), strlen($root) + 1));
            if (!is_subclass_of($class, NamedEntity::class) || (new ReflectionClass($class))->isAbstract()) {
                continue;
            }
            if (!is_subclass_of($class, SdkEntity::class)) {
                throw new LogicException("{$class} erbt nicht von " . SdkEntity::class);
            }
            $entities[] = $class;
        }
        sort($entities);

        return $entities;
    }

    /**
     * Properties, die die Entity selbst oder eine SDK-Basisklasse unter Datev\Entities deklariert.
     *
     * @param class-string $entity
     * @return array<string, ReflectionProperty>
     */
    public static function properties(string $entity): array {
        $properties = [];
        foreach ((new ReflectionClass($entity))->getProperties() as $property) {
            if (!$property->isStatic() && str_starts_with($property->getDeclaringClass()->getName(), 'Datev\\Entities\\')) {
                $properties[$property->getName()] = $property;
            }
        }

        return $properties;
    }

    public static function short(string $class): string {
        return str_replace('Datev\\Entities\\', '', $class);
    }

    /**
     * @param class-string|null $returns
     * @param array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string} $template
     */
    private static function addResponse(?string $returns, array $template): void {
        if ($returns === null) {
            return;
        }

        $list = is_subclass_of($returns, NamedValues::class);
        $entity = $list ? OpenApiProbe::listItemClass($returns) : $returns;
        $schema = OpenApiProbe::responseItemSchema($template['spec'], $template['operation'], $list, $entity);
        if ($entity !== null && $schema !== null) {
            self::collect($entity, $template['spec'], $schema, "{$template['method']} {$template['path']}");
        }
    }

    /**
     * @param array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string} $template
     */
    private static function addRequest(string $operation, array $template): void {
        $schema = self::requestSchema($template['spec'], $template['operation']);
        if ($schema === null) {
            return;
        }

        foreach ((new ReflectionMethod(...explode('::', $operation, 2)))->getParameters() as $parameter) {
            $type = $parameter->getType();
            foreach ($type instanceof ReflectionUnionType ? $type->getTypes() : [$type] as $part) {
                $name = $part instanceof ReflectionNamedType ? $part->getName() : '';
                $entity = is_subclass_of($name, NamedValues::class) ? OpenApiProbe::listItemClass($name) : $name;
                if ($entity !== null && class_exists($entity)) {
                    self::collect($entity, $template['spec'], $schema, "{$template['method']} {$template['path']}");
                }
            }
        }
    }

    /**
     * JSON-Schema des Anfragekörpers; bei Listen das eines Elements.
     *
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $operation
     * @return array<string, mixed>|null
     */
    public static function requestSchema(array $spec, array $operation): ?array {
        $schema = null;
        foreach (OpenApiProbe::resolve($spec, $operation['requestBody'] ?? [])['content'] ?? [] as $type => $content) {
            if ($schema === null && str_contains((string) $type, 'json')) {
                $schema = $content['schema'] ?? null;
            }
        }
        foreach ($operation['parameters'] ?? [] as $parameter) {
            $parameter = OpenApiProbe::resolve($spec, $parameter);
            if (($parameter['in'] ?? '') === 'body') {
                $schema = $parameter['schema'] ?? null;
            }
        }
        if (!is_array($schema)) {
            return null;
        }

        $resolved = OpenApiProbe::resolve($spec, $schema);

        return ($resolved['type'] ?? '') === 'array' ? ($resolved['items'] ?? null) : $schema;
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $schema
     */
    private static function collect(string $entity, array $spec, array $schema, string $source, int $depth = 0): void {
        if (!is_subclass_of($entity, NamedEntity::class) || $depth > 7) {
            return;
        }

        $key = $entity . md5((string) json_encode($schema)) . ($spec['info']['title'] ?? '');
        if (isset(self::$visited[$key])) {
            return;
        }
        self::$visited[$key] = true;

        $required = self::required($spec, $schema);
        foreach (OpenApiProbe::resolve($spec, $schema)['properties'] ?? [] as $name => $property) {
            $propertyName = OpenApiProbe::propertyName($entity, (string) $name);
            $resolved = OpenApiProbe::resolve($spec, $property);
            $exists = $propertyName !== null && property_exists($entity, $propertyName);
            self::$fields[$entity][$propertyName ?? (string) $name][] = [
                'json' => (string) $name,
                'exists' => $exists,
                'required' => in_array($name, $required, true),
                'source' => $source,
                'schema' => $resolved,
                'spec' => $spec,
            ];
            if (!$exists) {
                continue;
            }

            $type = (new ReflectionProperty($entity, $propertyName))->getType();
            $type = $type instanceof ReflectionNamedType ? $type->getName() : '';
            $item = is_subclass_of($type, NamedValues::class) ? OpenApiProbe::listItemClass($type) : null;
            if ($item !== null && is_array($resolved['items'] ?? null)) {
                self::collect($item, $spec, $resolved['items'], $source, $depth + 1);
            } elseif (isset($resolved['properties'])) {
                self::collect($type, $spec, $property, $source, $depth + 1);
            }
        }
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $schema
     * @return list<string>
     */
    private static function required(array $spec, array $schema): array {
        while (isset($schema['$ref'])) {
            $node = $spec;
            foreach (explode('/', substr($schema['$ref'], 2)) as $segment) {
                $node = $node[$segment];
            }
            $schema = $node;
        }

        $required = is_array($schema['required'] ?? null) ? array_values($schema['required']) : [];
        foreach ($schema['allOf'] ?? [] as $part) {
            $required = [...$required, ...self::required($spec, $part)];
        }

        return $required;
    }
}
