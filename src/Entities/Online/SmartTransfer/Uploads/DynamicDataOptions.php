<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DynamicDataOptions.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Uploads;

use Datev\Enums\Online\{SmartTransferColumnDataType, SmartTransferDynamicDataType, SmartTransferProcessingType};

/**
 * Konfiguration und Umformung beim Upload dynamischer Daten (POST /Upload/DynamicData).
 * Die Namen folgen den Formularfeldern configuration.* und transformation.* der Spec;
 * den Pflichtwert transformation.tableName nimmt der Upload selbst entgegen.
 *
 * Die Feldnamen mit Punkt stammen aus der Formularbindung von ASP.NET Core, gegen die der
 * Dienst gebaut ist. Listen und Wörterbücher folgen deshalb deren Schreibweise:
 * wiederholte Teile für Listen, name[i].feld für Spaltenobjekte, name[schlüssel] für
 * Wörterbücher. OpenAPI selbst legt die Kodierung komplexer Multipart-Felder nicht fest.
 */
final class DynamicDataOptions {
    /**
     * @param list<int> $removeLines Zeilennummern, die entfallen
     * @param array<int, array{index: int, name: string, value: string}> $insertColumns höchstens 50; wird neu durchnummeriert, weil die Bindung an der ersten Lücke endet
     * @param array<string, string> $setColumnNames
     * @param array<string, SmartTransferColumnDataType> $setColumnDataTypes
     * @param list<int> $setColumnKeys
     * @param list<int> $removeColumns
     * @param list<string> $trimHeaderCells
     * @param list<string> $trimRowCells
     */
    public function __construct(
        public readonly ?SmartTransferDynamicDataType $dynamicDataType = null,
        public readonly ?string $notificationEmail = null,
        public readonly ?SmartTransferProcessingType $processingType = null,
        public readonly ?int $removeTopLines = null,
        public readonly ?int $removeBottomLines = null,
        public readonly array $removeLines = [],
        public readonly ?string $delimiter = null,
        public readonly ?bool $removeRepeatingHeaders = null,
        public readonly ?bool $removeInvalidContent = null,
        public readonly array $insertColumns = [],
        public readonly array $setColumnNames = [],
        public readonly array $setColumnDataTypes = [],
        public readonly array $setColumnKeys = [],
        public readonly array $removeColumns = [],
        public readonly ?bool $insertPrimaryKey = null,
        public readonly ?bool $multiLineCsv = null,
        public readonly array $trimHeaderCells = [],
        public readonly array $trimRowCells = [],
        public readonly ?string $encoding = null,
    ) {}

    /**
     * Formularteile ohne Dateien und Tabellennamen.
     *
     * @return list<array{name: string, contents: string}>
     */
    public function toMultipart(): array {
        $fields = [
            'configuration.dynamicDataType' => $this->dynamicDataType?->value,
            'configuration.notificationEmail' => $this->notificationEmail,
            'configuration.processingType' => $this->processingType?->value,
            'transformation.removeTopLines' => $this->removeTopLines,
            'transformation.removeBottomLines' => $this->removeBottomLines,
            'transformation.removeLines' => $this->removeLines,
            'transformation.delimiter' => $this->delimiter,
            'transformation.removeRepeatingHeaders' => $this->removeRepeatingHeaders,
            'transformation.removeInvalidContent' => $this->removeInvalidContent,
            'transformation.setColumnKeys' => $this->setColumnKeys,
            'transformation.removeColumns' => $this->removeColumns,
            'transformation.insertPrimaryKey' => $this->insertPrimaryKey,
            'transformation.multiLineCsv' => $this->multiLineCsv,
            'transformation.trimHeaderCells' => $this->trimHeaderCells,
            'transformation.trimRowCells' => $this->trimRowCells,
            'transformation.encoding' => $this->encoding,
        ];

        $parts = [];
        foreach ($fields as $name => $value) {
            foreach (is_array($value) ? $value : [$value] as $item) {
                if ($item !== null) {
                    $parts[] = self::part($name, $item);
                }
            }
        }

        foreach (array_values($this->insertColumns) as $index => $column) {
            foreach (['index', 'name', 'value'] as $field) {
                $parts[] = self::part("transformation.insertColumns[{$index}].{$field}", $column[$field]);
            }
        }

        foreach ($this->setColumnNames as $column => $name) {
            $parts[] = self::part("transformation.setColumnNames[{$column}]", $name);
        }

        foreach ($this->setColumnDataTypes as $column => $type) {
            $parts[] = self::part("transformation.setColumnDataTypes[{$column}]", $type->value);
        }

        return $parts;
    }

    /**
     * @return array{name: string, contents: string}
     */
    private static function part(string $name, string|int|bool $value): array {
        return ['name' => $name, 'contents' => is_bool($value) ? ($value ? 'true' : 'false') : (string) $value];
    }
}
