<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : NamedEntity.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts;

use APIToolkit\Contracts\Abstracts\NamedEntity as ToolkitNamedEntity;
use APIToolkit\Contracts\Interfaces\{NamedEntityInterface, NamedValueInterface};
use BackedEnum;
use DateTime;
use DateTimeZone;
use Datev\Contracts\Interfaces\PayloadInterface;
use Datev\Contracts\Traits\{CollectsPayloadErrors, ParsesDates};
use ReflectionClass;
use ReflectionEnum;
use ReflectionNamedType;
use Throwable;
use UnexpectedValueException;

/**
 * Basis aller Entities des SDK.
 *
 * Lesen ist nachsichtig: Fehlt ein Feld, ist es null oder passt sein Wert nicht (neuer
 * Enum-Wert, Text statt Zahl), bleibt nur dieses Feld leer – eine Antwort oder Liste
 * scheitert nicht an einem Eintrag. Senden ist streng: Was nicht übernommen wurde, merkt
 * sich die Entity, und getPayloadErrors() nennt es, bevor eine Anfrage hinausgeht.
 */
abstract class NamedEntity extends ToolkitNamedEntity implements PayloadInterface {
    use CollectsPayloadErrors;
    use ParsesDates;

    /**
     * Dokumentierte Grenzen je Feld: required, min, max, scale (Nachkommastellen),
     * minLength, maxLength. Nur für Felder, die vor dem Senden geprüft werden.
     *
     * @var array<string, array{required?: true, min?: int|float, max?: int|float, scale?: int, minLength?: int, maxLength?: int}>
     */
    protected const LIMITS = [];

    /** DATEV erwartet Zeitangaben in mitteleuropäischer Zeit (Accounting-Spec, „Date specification with time zone“). */
    private const LOCAL_TIME_ZONE = 'Europe/Berlin';

    /** Mehr Nachkommastellen führt keine Spec; alles dahinter ist Rechenrest eines float. */
    private const FLOAT_PRECISION = 10;

    /** @var array<string, string> Feld => Grund, warum sein Wert nicht übernommen wurde */
    private array $invalidFields = [];

    /** @var array<array-key, string> Felder der letzten Eingabe, die die Entity nicht kennt */
    private array $unknownFields = [];

    /** @var array<string, true> Felder der letzten Eingabe */
    private array $touchedFields = [];

    /** @var array<string, true> Datumsfelder, deren Eingabe keine Zeitzone nannte */
    private array $localDates = [];

    /**
     * @param array<string, mixed>|object $data
     */
    public function setData(array|object $data): NamedEntityInterface {
        if ($data instanceof NamedEntityInterface) {
            $data = $data->toArray();
        }

        $data = (array) $data;
        $aliases = static::apiKeyAliases();
        $entity = new ReflectionClass($this);
        $this->unknownFields = [];
        $this->touchedFields = [];

        foreach ($data as $key => $value) {
            $field = $aliases[$key] ?? $key;
            if (is_string($field) && !property_exists(ToolkitNamedEntity::class, $field) && $entity->hasProperty($field)) {
                $this->touchedFields[$field] = true;

                continue;
            }

            if ($value !== null) {
                $this->unknownFields[$key] = 'unbekanntes Feld';
            }
            unset($data[$key]);
        }

        return parent::setData($data);
    }

    public function getPayloadErrors(bool $withUnknownFields = true): array {
        $errors = ($withUnknownFields ? $this->unknownFields : []) + $this->invalidFields + $this->limitErrors();

        foreach ($this->getEntityProperties(true) as $name => $property) {
            $errors += self::collectPayloadErrors($name, $property['value'], $withUnknownFields && isset($this->touchedFields[$name]));
        }

        return $errors;
    }

    /**
     * Unbekannte Felder zählen hier nicht: Eine Antwort bleibt gültig, wenn DATEV ein Feld ergänzt.
     */
    public function getValidationErrors(): array {
        return $this->getPayloadErrors(false) + parent::getValidationErrors();
    }

    /**
     * new Entity() bleibt leer. Das Toolkit belegte sonst jede Enum mit ihrem ersten Fall, jede
     * ID mit 0 und jede GUID mit einem Zufallswert, und toArray() gäbe das als Daten aus.
     */
    protected function initialize(): void {}

    protected function handleBasicType(string $key, mixed $val, ReflectionNamedType $type): void {
        if ($val instanceof BackedEnum) {
            $val = $val->value;
        } elseif ($val instanceof NamedValueInterface) {
            $val = $val->getValue();
        }

        if (in_array($type->getName(), ['int', 'float'], true) && is_string($val)) {
            $val = trim($val);
            if ($val === '') {
                $val = null;
            } elseif ($type->getName() === 'int') {
                // "05" und "00123" sind Zahlen; filter_var() hält die führende Null für einen Fehler.
                $val = preg_replace('/^([+-]?)0+(?=\d)/', '$1', $val);
            }
        }

        $this->assign($key, $val, $type, function () use ($key, $val, $type): void {
            if ($type->getName() === 'string' && is_array($val)) {
                throw new UnexpectedValueException('Text erwartet, ' . get_debug_type($val) . ' erhalten');
            }

            parent::handleBasicType($key, $val, $type);
        });
    }

    protected function handleComplexType(string $key, mixed $val, ReflectionNamedType $type): void {
        $class = $type->getName();
        $blank = is_string($val) && trim($val) === '';

        if (is_subclass_of($class, BackedEnum::class)) {
            $this->assign($key, $blank ? null : $val, $type, function () use ($key, $val, $class): void {
                $this->{$key} = $val instanceof $class ? $val : self::enumCase($class, $val);
            });
        } elseif ($class === DateTime::class) {
            unset($this->localDates[$key]);
            $this->assign($key, $blank ? null : $val, $type, function () use ($key, $val): void {
                $this->{$key} = self::parseDate($val);
                if (self::isLocalDate($val)) {
                    $this->localDates[$key] = true;
                }
            });
        } else {
            $this->assign($key, $val, $type, function () use ($key, $val, $type, $class): void {
                if ($val instanceof $class) {
                    $this->{$key} = $val;

                    return;
                }

                if ($val instanceof NamedValueInterface) {
                    $val = $val->getValue();
                } elseif ($val instanceof NamedEntityInterface) {
                    $val = $val->toArray();
                }

                parent::handleComplexType($key, $val, $type);
            });
        }
    }

    /**
     * @param array<string, mixed> $property
     * @return array<string, mixed>
     */
    protected function makeArray(string $key, array $property, bool $asStringValues, bool $dateAsStringValues, string $dateFormat): array {
        if ($property['value'] instanceof DateTime && isset($this->localDates[$key])) {
            // Eine Eingabe ohne Zeitzone meint die Ortszeit beim Empfänger, nicht die der PHP-Umgebung.
            $property['value'] = new DateTime($property['value']->format('Y-m-d H:i:s.u'), new DateTimeZone(self::LOCAL_TIME_ZONE));
        } elseif (is_float($property['value'])) {
            // 0.1 + 0.2 ginge sonst als 0.30000000000000004 hinaus.
            $property['value'] = self::withoutNoise($property['value'], static::LIMITS[$key]['scale'] ?? null);
        }

        return parent::makeArray($key, $property, $asStringValues, $dateAsStringValues, $dateFormat);
    }

    /**
     * Übernimmt einen Wert über $setter. Scheitert das, bleibt das Feld leer, und der Grund ist vermerkt.
     *
     * @param callable(): void $setter
     */
    private function assign(string $key, mixed $value, ReflectionNamedType $type, callable $setter): void {
        unset($this->invalidFields[$key]);

        if ($value === null) {
            $this->clear($key, $type);

            return;
        }

        try {
            $setter();
        } catch (Throwable $e) {
            $this->clear($key, $type);
            $this->reject($key, $e->getMessage());

            return;
        }

        if (($this->{$key} ?? null) === null) {
            $this->clear($key, $type);
            $this->reject($key, "ungültiger Wert für {$type->getName()}");
        }
    }

    private function clear(string $key, ReflectionNamedType $type): void {
        if ($type->allowsNull()) {
            $this->{$key} = null;
        } else {
            unset($this->{$key});
        }
    }

    private function reject(string $key, string $reason): void {
        $this->invalidFields[$key] = $reason;
        self::logWarning('Wert für ' . static::class . "::{$key} nicht übernommen: {$reason}");
    }

    /**
     * Schreibweise und Typ sind nachrangig, solange der Fall eindeutig ist ("h" für H, "1" für 1).
     *
     * @param class-string<BackedEnum> $enum
     */
    private static function enumCase(string $enum, mixed $value): BackedEnum {
        if (is_int($value) || is_float($value) || is_string($value)) {
            $matches = array_filter($enum::cases(), static fn (BackedEnum $case): bool => (string) $case->value === (string) $value)
                ?: array_filter($enum::cases(), static fn (BackedEnum $case): bool => strcasecmp((string) $case->value, trim((string) $value)) === 0);
            if (count($matches) === 1) {
                return reset($matches);
            }
        }

        throw new UnexpectedValueException('kein Wert von ' . (new ReflectionEnum($enum))->getShortName() . ': '
            . (is_scalar($value) ? var_export($value, true) : get_debug_type($value)));
    }

    /**
     * @return array<string, string>
     */
    private function limitErrors(): array {
        $errors = [];
        foreach (static::LIMITS as $field => $limits) {
            $value = $this->{$field} ?? null;
            if ($value instanceof NamedValueInterface) {
                $value = $value->getValue();
            }

            if ($value === null) {
                if (isset($limits['required']) && !isset($this->invalidFields[$field])) {
                    $errors[$field] = 'Pflichtfeld fehlt';
                }

                continue;
            }

            $error = is_int($value) || is_float($value) ? self::numberError($value, $limits) : null;
            $error ??= is_string($value) ? self::lengthError($value, $limits) : null;
            if ($error !== null) {
                $errors[$field] = $error;
            }
        }

        return $errors;
    }

    /**
     * @param array{min?: int|float, max?: int|float, scale?: int, ...} $limits
     */
    private static function numberError(int|float $value, array $limits): ?string {
        if (is_float($value)) {
            $value = self::withoutNoise($value, $limits['scale'] ?? null);
        }

        return match (true) {
            isset($limits['scale']) && $value != round($value, $limits['scale']) => "mehr als {$limits['scale']} Nachkommastellen",
            isset($limits['min']) && $value < $limits['min'] => "kleiner als {$limits['min']}",
            isset($limits['max']) && $value > $limits['max'] => "größer als {$limits['max']}",
            default => null,
        };
    }

    /**
     * @param array{minLength?: int, maxLength?: int, ...} $limits
     */
    private static function lengthError(string $value, array $limits): ?string {
        $length = mb_strlen($value);

        return match (true) {
            isset($limits['minLength']) && $length < $limits['minLength'] => "kürzer als {$limits['minLength']} Zeichen",
            isset($limits['maxLength']) && $length > $limits['maxLength'] => "länger als {$limits['maxLength']} Zeichen",
            default => null,
        };
    }

    /**
     * Entfernt den Rechenrest eines float; echte Nachkommastellen über $scale hinaus bleiben stehen.
     */
    private static function withoutNoise(float $value, ?int $scale): float {
        $rounded = round($value, $scale ?? self::FLOAT_PRECISION);
        $tolerance = 10 ** -self::FLOAT_PRECISION + abs($value) * PHP_FLOAT_EPSILON * 4;

        return abs($value - $rounded) <= $tolerance ? $rounded : round($value, self::FLOAT_PRECISION);
    }
}
