<?php
/*
 * Created on   : Wed Nov 11 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiProbe.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Support;

use APIToolkit\Contracts\Abstracts\{AbstractUuid, NamedEntity, NamedValue, NamedValues};
use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Entities\ID;
use BackedEnum;
use DateTime;
use Datev\API\Online\OnlineService;
use Datev\Contracts\Abstracts\NamedEntity as SdkEntity;
use Error;
use Psr\Log\{LoggerInterface, NullLogger};
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionProperty;
use ReflectionType;
use ReflectionUnionType;
use stdClass;
use Tests\Mocks\MockClient;
use Throwable;

/**
 * Ruft jede öffentliche Methode der Endpunkte mit Platzhalterwerten gegen einen
 * aufzeichnenden Client auf und ordnet die Requests den Operationen der
 * OpenAPI-Dateien unter docs/OpenAPI zu.
 */
final class OpenApiProbe {
    public const UUID = '11111111-2222-4333-8444-555555555555';

    /**
     * default: alle Setter mit Platzhalter. Die übrigen Läufe finden Wege, die erst
     * ohne Setter (globale Liste), mit eingeschalteten Bool-Settern
     * (Adressaten-Löschprotokoll) oder mit null statt ID (Liste statt Einzelabruf)
     * entstehen; sie zählen nur für die Abdeckung.
     */
    private const VARIANTS = ['default', 'without-setters', 'flags-on', 'nulls'];

    /** @var array<string, list<array{endpoint: string, operation: string, method: string, path: string, suffix: string, returns: class-string|null, template: array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}|null, variant: bool, mode: string, retry: mixed, idempotent: mixed, accept: string}>> */
    private static array $calls = [];

    /** @var array<string, list<array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}>> */
    private static array $templates = [];

    /** Ersetzt in requestsWithId() jede Text-ID der Aufrufe. */
    private static ?string $id = null;

    /**
     * Alle aufgezeichneten Requests eines API-Typs mit zugeordneter Spec-Operation (oder null).
     *
     * @return list<array{endpoint: string, operation: string, method: string, path: string, suffix: string, returns: class-string|null, template: array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}|null, variant: bool, mode: string, retry: mixed, idempotent: mixed, accept: string}>
     */
    public static function calls(string $kind): array {
        if (isset(self::$calls[$kind])) {
            return self::$calls[$kind];
        }

        $calls = [];

        foreach (self::endpoints($kind) as $relative => $reflection) {
            $suffix = trim((string) $reflection->getProperty('endpointSuffix')->getDefaultValue(), '/');
            $templates = self::templatesFor($kind, $relative);

            foreach (self::operations($reflection) as $method) {
                foreach (self::VARIANTS as $variant) {
                    $client = new MockClient;
                    // 404 des Mock-Clients oder fehlende Pflichtwerte zählen hier nicht, nur der Request.
                    self::invoke($reflection, $method, $client, $variant);

                    foreach ($client->getRecordedRequests() as $recorded) {
                        $path = self::requestPath($kind, $recorded['uri']);
                        $httpMethod = strtoupper($recorded['method']);

                        $calls[] = [
                            'endpoint' => $relative,
                            'operation' => "{$relative}::{$method->getName()}",
                            'method' => $httpMethod,
                            'path' => $path,
                            'suffix' => $suffix,
                            'returns' => self::returnedEntity($method),
                            'template' => self::match($templates, $httpMethod, $path),
                            'variant' => $variant !== 'default',
                            'mode' => $variant,
                            'retry' => $recorded['options']['retry_non_idempotent'] ?? null,
                            'idempotent' => $recorded['options']['idempotent'] ?? null,
                            'accept' => (string) ($recorded['options']['headers']['Accept'] ?? 'application/json'),
                        ];
                    }
                }
            }
        }
        return self::$calls[$kind] = $calls;
    }

    /**
     * Alle Requests, wenn der Aufrufer für jede ID, die kein GUID ist, $id übergibt.
     *
     * @return list<array{operation: string, uri: string, template: string|null}>
     */
    public static function requestsWithId(string $kind, string $id): array {
        self::$id = $id;

        try {
            $requests = [];
            foreach (self::endpoints($kind) as $relative => $reflection) {
                foreach (self::operations($reflection) as $method) {
                    $client = new MockClient;
                    self::invoke($reflection, $method, $client);
                    foreach ($client->getRecordedRequests() as $recorded) {
                        $requests[] = [
                            'operation' => "{$relative}::{$method->getName()}",
                            'uri' => $recorded['uri'],
                            'template' => self::match(self::templatesFor($kind, $relative), strtoupper($recorded['method']), self::requestPath($kind, $recorded['uri']))['path'] ?? null,
                        ];
                    }
                }
            }

            return $requests;
        } finally {
            self::$id = null;
        }
    }

    /**
     * Ruft jeden Schreibweg noch einmal auf und antwortet mit jedem Erfolgsstatus, den die Spec für
     * die getroffene Operation nennt: Body nur, wo die Spec einen beschreibt, Link und Location nur,
     * wo sie dort stehen. error trägt die Ausnahme, mit der ein Erfolg endete.
     *
     * @return list<array{operation: string, method: string, path: string, code: int, id: string|null, returnType: string, result: mixed, error: Throwable|null}>
     */
    public static function replayWrites(string $kind): array {
        $endpoints = iterator_to_array(self::endpoints($kind));
        $replayed = [];
        $seen = [];

        foreach (self::calls($kind) as $call) {
            $template = $call['template'];
            $key = "{$call['operation']} {$call['method']} " . ($template['path'] ?? '');
            if ($call['variant'] || $call['method'] === 'GET' || $template === null || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $method = new ReflectionMethod($endpoints[$call['endpoint']]->getName(), explode('::', $call['operation'])[1]);
            foreach ($template['operation']['responses'] as $code => $response) {
                if (!is_numeric($code) || (int) $code >= 400) {
                    continue;
                }

                [$headers, $id] = self::responseHeaders($template['spec'], self::resolve($template['spec'], $response));
                $client = (new MockClient)->registerMockResponse(
                    $call['method'],
                    '*',
                    (int) $code,
                    self::responseBody($template['spec'], self::resolve($template['spec'], $response), $call['returns'], $headers),
                    $headers
                );
                [$result, $error] = self::invoke($endpoints[$call['endpoint']], $method, $client);

                $replayed[] = [
                    'operation' => $call['operation'],
                    'method' => $call['method'],
                    'path' => $template['path'],
                    'code' => (int) $code,
                    'id' => $id,
                    'returnType' => ltrim((string) $method->getReturnType(), '?'),
                    'result' => $result,
                    'error' => $error,
                ];
            }
        }

        return $replayed;
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $response
     * @return array{0: array<string, string>, 1: string|null} Header und die ID, die sie nennen
     */
    private static function responseHeaders(array $spec, array $response): array {
        $headers = [];
        $id = null;
        foreach (array_keys($response['headers'] ?? []) as $name) {
            $url = 'https://127.0.0.1:58452/datev/api/' . self::UUID;
            if (in_array(strtolower((string) $name), ['link', 'location'], true)) {
                $headers[(string) $name] = strtolower((string) $name) === 'link' ? "<{$url}>; rel=\"self\"" : $url;
                $id = self::UUID;
            }
        }

        return [$headers, $id];
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $response
     * @param class-string|null $entity
     * @param array<string, string> $headers
     */
    private static function responseBody(array $spec, array $response, ?string $entity, array &$headers): string {
        $schema = $response['schema'] ?? null;
        $type = $schema === null ? null : 'application/json';
        foreach ($response['content'] ?? [] as $contentType => $content) {
            if ($type === null || str_contains((string) $contentType, 'json')) {
                $type = (string) $contentType;
                $schema = $content['schema'] ?? null;
            }
        }
        if ($type === null) {
            return '';
        }

        $headers['Content-Type'] = $type;
        if (!str_contains($type, 'json')) {
            return 'x';
        }

        $list = $entity !== null && is_subclass_of($entity, NamedValues::class);

        return json_encode(self::example($spec, $schema ?? [], $list ? self::listItemClass($entity) : $entity), JSON_THROW_ON_ERROR);
    }

    /**
     * @return iterable<string, ReflectionClass<object>> Klassenname relativ zum Endpunktordner => Klasse
     */
    private static function endpoints(string $kind): iterable {
        $root = dirname(__DIR__, 2) . "/src/API/{$kind}/Endpoints";

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relative = str_replace(['/', '.php'], ['\\', ''], substr($file->getPathname(), strlen($root) + 1));
            $class = "Datev\\API\\{$kind}\\Endpoints\\{$relative}";
            if (class_exists($class) && !(new ReflectionClass($class))->isAbstract()) {
                yield $relative => new ReflectionClass($class);
            }
        }
    }

    /**
     * @param ReflectionClass<object> $reflection
     * @return array{0: mixed, 1: Throwable|null} Ergebnis und Ausnahme des Aufrufs
     */
    private static function invoke(ReflectionClass $reflection, ReflectionMethod $method, MockClient $client, string $variant = 'default'): array {
        $endpoint = self::instantiate($reflection, $client);
        if ($endpoint === null) {
            return [null, null];
        }

        if ($variant !== 'without-setters') {
            self::applySetters($reflection, $endpoint, $variant === 'flags-on');
        }

        try {
            return [$method->invoke($endpoint, ...self::arguments($method, $variant === 'nulls')), null];
        } catch (Throwable $e) {
            self::failOnRecursion($e);

            return [null, $e];
        }
    }

    private static function requestPath(string $kind, string $uri): string {
        $path = (string) parse_url($uri, PHP_URL_PATH);

        return $kind === 'Online' ? ltrim($path, '/') : $path;
    }

    /**
     * Schema der Erfolgsantwort einer Operation; bei Listen das Schema eines Elements.
     *
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $operation
     * @param class-string|null $itemClass Eintragsklasse der Liste; beschreibt das Objekt sie selbst, ist es keine Hülle
     * @return array<string, mixed>|null
     */
    public static function responseItemSchema(array $spec, array $operation, bool $list, ?string $itemClass = null): ?array {
        foreach (['200', '201'] as $code) {
            $response = isset($operation['responses'][$code]) ? self::resolve($spec, $operation['responses'][$code]) : null;
            $schema = $response['schema'] ?? null;
            foreach ($response['content'] ?? [] as $type => $content) {
                if ($schema === null && str_contains((string) $type, 'json')) {
                    $schema = $content['schema'] ?? null;
                }
            }
            if (!is_array($schema)) {
                continue;
            }

            $resolved = self::resolve($spec, $schema);
            if (($resolved['type'] ?? '') === 'array') {
                return self::resolve($spec, $resolved['items'] ?? []);
            }
            if ($list && !self::describes($itemClass, $resolved)) {
                // Listen in einer Hülle (SCIM "Resources", "content" …)
                foreach ($resolved['properties'] ?? [] as $property) {
                    $property = self::resolve($spec, $property);
                    if (($property['type'] ?? '') === 'array' && isset(self::resolve($spec, $property['items'] ?? [])['properties'])) {
                        return self::resolve($spec, $property['items']);
                    }
                }
            }

            return $resolved;
        }

        return null;
    }

    /**
     * Ein Objekt-Schema beschreibt die Eintragsklasse, wenn sie mindestens die Hälfte seiner Felder führt
     * (hr:exports liefert für einen Zeitraum eine Liste der Monatsobjekte, die Spec nur das Objekt).
     *
     * @param class-string|null $itemClass
     * @param array<string, mixed> $schema
     */
    private static function describes(?string $itemClass, array $schema): bool {
        $properties = array_keys($schema['properties'] ?? []);
        if ($itemClass === null || $properties === []) {
            return false;
        }

        $known = array_filter($properties, static fn (int|string $name): bool => is_string($name) && property_exists($itemClass, $name));

        return count($known) * 2 >= count($properties);
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $schema
     * @return array<string, mixed>
     */
    public static function resolve(array $spec, array $schema): array {
        while (isset($schema['$ref'])) {
            $node = $spec;
            foreach (explode('/', substr($schema['$ref'], 2)) as $segment) {
                $node = $node[$segment];
            }
            $schema = $node;
        }

        if (isset($schema['allOf'])) {
            $merged = ['properties' => $schema['properties'] ?? []] + $schema + ['type' => 'object'];
            foreach ($schema['allOf'] as $part) {
                $part = self::resolve($spec, $part);
                $merged['properties'] += $part['properties'] ?? [];
                if (!isset($part['properties']) && isset($part['type'])) {
                    $merged['type'] = $part['type'];
                }
            }
            unset($merged['allOf']);
            if ($merged['properties'] === []) {
                unset($merged['properties']);
            }

            return $merged;
        }

        return $schema;
    }

    /**
     * Beispielwert aus dem Schema; Felder mit Enum-Typ in der Entität bekommen einen gültigen Fall.
     *
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $schema
     * @param class-string|null $entity
     */
    public static function example(array $spec, array $schema, ?string $entity, int $depth = 0): mixed {
        $schema = self::resolve($spec, $schema);
        $type = $schema['type'] ?? (isset($schema['properties']) ? 'object' : 'string');

        if (isset($schema['enum'])) {
            return $schema['enum'][0];
        }

        if ($type === 'object' && isset($schema['properties'])) {
            if ($depth > 4) {
                return new stdClass;
            }

            $object = [];
            foreach ($schema['properties'] as $name => $property) {
                $object[$name] = self::example($spec, $property, null, $depth + 1);
                $propertyName = self::propertyName($entity, (string) $name);
                $propertyType = $entity !== null && $propertyName !== null && property_exists($entity, $propertyName) ? (new ReflectionProperty($entity, $propertyName))->getType() : null;
                if ($propertyType instanceof ReflectionNamedType && !$propertyType->isBuiltin()) {
                    $object[$name] = self::exampleForType($spec, $property, $propertyType->getName(), $object[$name], $depth);
                }
            }

            return $object;
        }

        if ($type === 'array') {
            return [self::example($spec, $schema['items'] ?? [], null, $depth + 1)];
        }

        if (array_key_exists('example', $schema)) {
            return $schema['example'];
        }

        return match ($type) {
            'integer' => 7,
            'number' => 1.5,
            'boolean' => true,
            'object' => [],
            default => match (strtolower((string) ($schema['format'] ?? ''))) {
                'date-time', 'datetime' => '2024-01-01T00:00:00+01:00',
                'date' => '2024-01-01',
                default => 'x',
            },
        };
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $property
     */
    private static function exampleForType(array $spec, array $property, string $type, mixed $value, int $depth): mixed {
        if (is_subclass_of($type, BackedEnum::class) && !isset(self::resolve($spec, $property)['enum'])) {
            return $type::cases()[0]->value;
        }
        if (is_subclass_of($type, NamedEntity::class)) {
            return self::example($spec, $property, $type, $depth + 1);
        }
        if (is_subclass_of($type, NamedValues::class)) {
            $item = self::listItemClass($type);
            $items = self::resolve($spec, $property)['items'] ?? null;

            return ($item !== null && is_array($items)) ? [self::example($spec, $items, $item, $depth + 1)] : $value;
        }

        return $value;
    }

    /**
     * PHP-Property zu einem JSON-Schlüssel, null wenn keine passt. Abweichende Namen
     * ("$ref", SCIM-URN, "… (sales_value)") nennt die Entität in apiKeyAliases().
     *
     * @param class-string|null $entity
     */
    public static function propertyName(?string $entity, string $name): ?string {
        if ($entity !== null && method_exists($entity, 'apiKeyAliases')) {
            $name = $entity::apiKeyAliases()[$name] ?? $name;
        }

        return preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name) === 1 ? $name : null;
    }

    /**
     * @param class-string $listClass
     * @return class-string|null
     */
    public static function listItemClass(string $listClass): ?string {
        try {
            $item = (new ReflectionClass($listClass))->getProperty('valueClassName')->getValue(new $listClass);
        } catch (Throwable $e) {
            self::failOnRecursion($e);
            return null;
        }

        return is_string($item) && class_exists($item) ? $item : null;
    }

    /**
     * @param ReflectionClass<object> $reflection
     * @return list<ReflectionMethod>
     */
    private static function operations(ReflectionClass $reflection): array {
        return array_values(array_filter(
            $reflection->getMethods(ReflectionMethod::IS_PUBLIC),
            static fn (ReflectionMethod $method): bool => str_starts_with($method->getDeclaringClass()->getName(), 'Datev\\')
                && !$method->isConstructor()
                && !$method->isStatic()
                && !str_starts_with($method->getName(), 'set')
        ));
    }

    /**
     * @param ReflectionClass<object> $reflection
     */
    private static function instantiate(ReflectionClass $reflection, MockClient $client): ?object {
        $arguments = [];

        foreach ($reflection->getConstructor()?->getParameters() ?? [] as $parameter) {
            $type = $parameter->getType();
            $name = $type instanceof ReflectionNamedType ? $type->getName() : '';

            $arguments[] = match (true) {
                is_a($name, ApiClientInterface::class, true) => $client,
                is_a($name, LoggerInterface::class, true) => new NullLogger,
                $parameter->getName() === 'fiscalYearId' => self::$id ?? '20240101',
                $parameter->getName() === 'personnelNumber' => self::$id ?? '00001',
                $parameter->isOptional() && !$type instanceof ReflectionUnionType => $parameter->getDefaultValue(),
                default => self::dummy($type) ?? ($parameter->isOptional() ? $parameter->getDefaultValue() : null),
            };
        }

        try {
            return $reflection->newInstanceArgs($arguments);
        } catch (Throwable $e) {
            self::failOnRecursion($e);
            return null;
        }
    }

    /**
     * @param ReflectionClass<object> $reflection
     */
    private static function applySetters(ReflectionClass $reflection, object $endpoint, bool $flagsOn = false): void {
        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $setter) {
            if (!str_starts_with($setter->getName(), 'set') || $setter->getNumberOfParameters() !== 1) {
                continue;
            }

            $type = $setter->getParameters()[0]->getType();
            $value = ($flagsOn && $type instanceof ReflectionNamedType && $type->getName() === 'bool') ? true : self::dummy($type);
            if ($value === null) {
                continue;
            }

            try {
                $setter->invoke($endpoint, $value);
            } catch (Throwable $e) {
                self::failOnRecursion($e);
                // Setter mit zusätzlicher Prüfung; der Aufruf läuft dann ohne diesen Wert.
            }
        }
    }

    /**
     * @return list<mixed>
     */
    private static function arguments(ReflectionMethod $method, bool $nulls = false): array {
        $arguments = [];

        foreach ($method->getParameters() as $parameter) {
            $type = $parameter->getType();
            if ($nulls && $type !== null && $type->allowsNull()) {
                $arguments[] = null;
                continue;
            }
            if ($type === null) {
                $arguments[] = self::untypedArgument($method);
                continue;
            }
            $isId = $type instanceof ReflectionNamedType && is_a($type->getName(), ID::class, true);

            $arguments[] = ($parameter->isOptional() && $parameter->getDefaultValue() !== null && !$isId)
                ? $parameter->getDefaultValue()
                : (self::dummy($type) ?? ($parameter->isOptional() ? $parameter->getDefaultValue() : null));
        }

        return $arguments;
    }

    /**
     * Untypisierte Parameter (PostableEndpointInterface::create($data)) erwarten meist die
     * Entität, die die Methode auch zurückgibt.
     */
    private static function untypedArgument(ReflectionMethod $method): mixed {
        $returned = self::returnedEntity($method);

        return match (true) {
            $returned === null || !is_subclass_of($returned, NamedEntity::class) => [],
            is_subclass_of($returned, SdkEntity::class) => new $returned(self::requiredFields($returned)),
            default => self::create($returned) ?? [],
        };
    }

    private static function dummy(?ReflectionType $type): mixed {
        if ($type instanceof ReflectionUnionType) {
            foreach ($type->getTypes() as $part) {
                if ($part instanceof ReflectionNamedType && $part->getName() === 'string') {
                    return self::$id ?? '12345-67890';
                }
            }
            foreach ($type->getTypes() as $part) {
                $value = self::dummy($part);
                if ($value !== null) {
                    return $value;
                }
            }

            return null;
        }

        if (!$type instanceof ReflectionNamedType) {
            return null;
        }

        $name = $type->getName();

        return match (true) {
            $name === 'int' => 5,
            $name === 'string' => self::$id ?? 's1',
            $name === 'bool' => false,
            $name === 'float' => 1.0,
            $name === 'array' => [],
            $name === ID::class => new ID(self::$id ?? 77),
            enum_exists($name) => $name::cases()[0] ?? null,
            is_a($name, AbstractUuid::class, true) => new $name(self::UUID),
            is_a($name, ID::class, true) => new $name(self::$id ?? 42),
            is_subclass_of($name, SdkEntity::class) && !(new ReflectionClass($name))->isAbstract() => new $name(self::requiredFields($name)),
            class_exists($name) && !(new ReflectionClass($name))->isAbstract() => self::create($name),
            default => null,
        };
    }

    /**
     * Werte für die Pflichtfelder, ohne die ein Endpunkt die Entity nicht sendet.
     *
     * @param class-string<SdkEntity> $entity
     * @return array<string, mixed>
     */
    private static function requiredFields(string $entity): array {
        $data = [];
        $limits = (new ReflectionClass($entity))->getConstant('LIMITS');
        foreach (is_array($limits) ? $limits : [] as $field => $limit) {
            if (isset($limit['required'])) {
                $type = (new ReflectionProperty($entity, $field))->getType();
                $data[$field] = $type instanceof ReflectionNamedType && $type->getName() === DateTime::class ? '2026-01-01' : self::dummy($type);
            }
        }

        return $data;
    }

    /**
     * Endlosrekursion ist ein echter Fehler: PHP 8.2 stürzt dabei ab, ab 8.3 bliebe der Error sonst unbemerkt.
     */
    private static function failOnRecursion(Throwable $e): void {
        if ($e instanceof Error && str_contains($e->getMessage(), 'Maximum call stack size')) {
            throw $e;
        }
    }

    private static function create(string $class): ?object {
        try {
            return new $class;
        } catch (Throwable $e) {
            self::failOnRecursion($e);
            return null;
        }
    }

    /**
     * @return class-string|null
     */
    private static function returnedEntity(ReflectionMethod $method): ?string {
        $type = $method->getReturnType();
        if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
            return null;
        }

        $name = $type->getName();

        return is_subclass_of($name, NamedEntity::class) || is_subclass_of($name, NamedValues::class) ? $name : null;
    }

    /**
     * @return list<array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}>
     */
    private static function templatesFor(string $kind, string $relative): array {
        if ($kind === 'Online') {
            $folder = explode('\\', $relative)[0];
            if (!isset(self::$templates["Online:{$folder}"])) {
                $service = self::onlineService($folder);
                $file = $service === null ? null : OpenApiSpecs::online($service);
                self::$templates["Online:{$folder}"] = $file === null ? [] : self::mostSpecificFirst(self::parse($file, true));
            }

            return self::$templates["Online:{$folder}"];
        }

        if (!isset(self::$templates['Desktop'])) {
            $all = [];
            foreach (array_keys(OpenApiSpecs::DESKTOP) as $domain) {
                $file = OpenApiSpecs::desktop($domain);
                if ($file !== null) {
                    $all = array_merge($all, self::parse($file, false));
                }
            }
            self::$templates['Desktop'] = self::mostSpecificFirst($all);
        }

        return self::$templates['Desktop'];
    }

    /**
     * Der spezifischste Pfad gewinnt (/clients/deletion-log vor /clients/{client-id}).
     *
     * @param list<array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}> $templates
     * @return list<array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}>
     */
    private static function mostSpecificFirst(array $templates): array {
        usort($templates, static fn (array $a, array $b): int => substr_count($a['path'], '{') <=> substr_count($b['path'], '{'));

        return $templates;
    }

    /**
     * Online-Endpunktordner tragen den Namen ihres Dienstes (OnlineService::domain()).
     */
    public static function onlineService(string $folder): ?OnlineService {
        foreach (OnlineService::cases() as $service) {
            if ($service->domain() === $folder) {
                return $service;
            }
        }

        return null;
    }

    /**
     * @return list<array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}>
     */
    private static function parse(string $file, bool $relative): array {
        $spec = json_decode((string) file_get_contents($file), true);
        if (!is_array($spec)) {
            return [];
        }

        // OpenAPI 3 nennt den Basispfad in servers, Swagger 2 in basePath; Online-Pfade sind dienstrelativ.
        $bases = $relative ? [''] : (isset($spec['servers'])
            ? array_map(static fn (array $server): string => (string) parse_url($server['url'], PHP_URL_PATH), $spec['servers'])
            : [(string) ($spec['basePath'] ?? '')]);

        $templates = [];
        foreach ($spec['paths'] as $path => $operations) {
            foreach ($operations as $httpMethod => $operation) {
                if (!in_array($httpMethod, ['get', 'post', 'put', 'patch', 'delete'], true)) {
                    continue;
                }

                foreach (array_unique($bases) as $base) {
                    $full = $relative ? ltrim($path, '/') : rtrim($base, '/') . $path;
                    $pattern = preg_replace('#\\\\\{[^/]+?\\\\\}#', '[^/]+', preg_quote($full, '#'));
                    $templates[] = ['method' => strtoupper($httpMethod), 'pattern' => "#^{$pattern}$#", 'spec' => $spec, 'operation' => $operation, 'path' => $path];
                }
            }
        }

        return $templates;
    }

    /**
     * @param list<array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}> $templates
     * @return array{method: string, pattern: string, spec: array<string, mixed>, operation: array<string, mixed>, path: string}|null
     */
    private static function match(array $templates, string $method, string $path): ?array {
        foreach ($templates as $template) {
            if ($template['method'] === $method && preg_match($template['pattern'], $path) === 1) {
                return $template;
            }
        }

        return null;
    }

    /**
     * NamedValue-Typen (ID, IBAN, E-Mail …) tragen einen Skalar; für die Typprüfung gelten sie als skalar.
     */
    public static function isScalarValue(string $type): bool {
        return is_subclass_of($type, NamedValue::class);
    }
}
