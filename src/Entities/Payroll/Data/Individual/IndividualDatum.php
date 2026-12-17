<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IndividualDatum.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\Data\Individual;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Psr\Log\LoggerInterface;

class IndividualDatum extends NamedEntity implements IdentifiableNamedEntityInterface {
    private const FIELD_SETS = 8;

    protected IndividualDatumID $id;
    /**
     * Feldsatz n der Spec (long_field_name{n} …) unter dem Schlüssel n - 1; fehlende Sätze bleiben Lücken.
     *
     * @var array<int, IndividualDatumRecord>
     */
    protected ?array $data;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): IndividualDatumID {
        return $this->id;
    }

    /**
     * @param mixed $data
     */
    public function setData($data): NamedEntityInterface {
        if (is_array($data)) {
            if (isset($data['id'])) {
                $this->id = new IndividualDatumID($data['id']);
            }

            $this->data = [];

            for ($number = 1; $number <= self::FIELD_SETS; $number++) {
                $suffix = $number === 1 ? '' : (string) $number;
                $keys = ["long_field_name{$suffix}", "short_field_name{$suffix}", "date{$suffix}", "amount{$suffix}"];

                if ($number > 1 && array_intersect($keys, array_keys($data)) === []) {
                    continue;
                }

                $this->data[$number - 1] = new IndividualDatumRecord([
                    'long_field_name' => $data[$keys[0]] ?? null,
                    'short_field_name' => $data[$keys[1]] ?? null,
                    'date' => $data[$keys[2]] ?? null,
                    'amount' => isset($data[$keys[3]]) ? (float) $data[$keys[3]] : null,
                ], self::$logger);
            }
        }

        return $this;
    }

    /**
     * @return array<array-key, mixed>
     */
    public function toArray(): array {
        $result = [
            'id' => $this->getID()->toString(),
        ];

        foreach ($this->data ?? [] as $index => $record) {
            $suffix = $index === 0 ? '' : (string) ($index + 1);

            $result["long_field_name{$suffix}"] = $record->getLongFieldName();
            $result["short_field_name{$suffix}"] = $record->getShortFieldName();
            $result["date{$suffix}"] = $record->getDate()?->format('Y-m-d');
            $result["amount{$suffix}"] = $record->getAmount()?->toFloat();
        }

        return $result;
    }

    /**
     * @return array<int, IndividualDatumRecord>
     */
    public function getRecords(): array {
        return $this->data ?? [];
    }

    public function getLongFieldName(): ?string {
        return $this->record(1)?->getLongFieldName();
    }

    public function getShortFieldName(): ?string {
        return $this->record(1)?->getShortFieldName();
    }

    public function getDate(): ?DateTime {
        return $this->record(1)?->getDate();
    }

    public function getAmount(): ?float {
        return $this->record(1)?->getAmount()?->toFloat();
    }

    public function getLongFieldName2(): ?string {
        return $this->record(2)?->getLongFieldName();
    }

    public function getShortFieldName2(): ?string {
        return $this->record(2)?->getShortFieldName();
    }

    public function getDate2(): ?DateTime {
        return $this->record(2)?->getDate();
    }

    public function getAmount2(): ?float {
        return $this->record(2)?->getAmount()?->toFloat();
    }

    public function getLongFieldName3(): ?string {
        return $this->record(3)?->getLongFieldName();
    }

    public function getShortFieldName3(): ?string {
        return $this->record(3)?->getShortFieldName();
    }

    public function getDate3(): ?DateTime {
        return $this->record(3)?->getDate();
    }

    public function getAmount3(): ?float {
        return $this->record(3)?->getAmount()?->toFloat();
    }

    public function getLongFieldName4(): ?string {
        return $this->record(4)?->getLongFieldName();
    }

    public function getShortFieldName4(): ?string {
        return $this->record(4)?->getShortFieldName();
    }

    public function getDate4(): ?DateTime {
        return $this->record(4)?->getDate();
    }

    public function getAmount4(): ?float {
        return $this->record(4)?->getAmount()?->toFloat();
    }

    public function getLongFieldName5(): ?string {
        return $this->record(5)?->getLongFieldName();
    }

    public function getShortFieldName5(): ?string {
        return $this->record(5)?->getShortFieldName();
    }

    public function getDate5(): ?DateTime {
        return $this->record(5)?->getDate();
    }

    public function getAmount5(): ?float {
        return $this->record(5)?->getAmount()?->toFloat();
    }

    public function getLongFieldName6(): ?string {
        return $this->record(6)?->getLongFieldName();
    }

    public function getShortFieldName6(): ?string {
        return $this->record(6)?->getShortFieldName();
    }

    public function getDate6(): ?DateTime {
        return $this->record(6)?->getDate();
    }

    public function getAmount6(): ?float {
        return $this->record(6)?->getAmount()?->toFloat();
    }

    public function getLongFieldName7(): ?string {
        return $this->record(7)?->getLongFieldName();
    }

    public function getShortFieldName7(): ?string {
        return $this->record(7)?->getShortFieldName();
    }

    public function getDate7(): ?DateTime {
        return $this->record(7)?->getDate();
    }

    public function getAmount7(): ?float {
        return $this->record(7)?->getAmount()?->toFloat();
    }

    public function getLongFieldName8(): ?string {
        return $this->record(8)?->getLongFieldName();
    }

    public function getShortFieldName8(): ?string {
        return $this->record(8)?->getShortFieldName();
    }

    public function getDate8(): ?DateTime {
        return $this->record(8)?->getDate();
    }

    public function getAmount8(): ?float {
        return $this->record(8)?->getAmount()?->toFloat();
    }

    private function record(int $number): ?IndividualDatumRecord {
        return $this->data[$number - 1] ?? null;
    }
}
