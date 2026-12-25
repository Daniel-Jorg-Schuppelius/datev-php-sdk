<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MonthlyRecord.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\MonthlyRecords;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Datev\Entities\Payroll\Salaries\SalaryTypes\ID\SalaryTypeID;
use Psr\Log\LoggerInterface;

class MonthlyRecord extends NamedEntity implements IdentifiableNamedEntityInterface {
    use DateOnlyFormat;

    protected ?MonthlyRecordID $id;
    protected ?string $personnel_number;
    protected ?DateTime $month_of_emergence;
    protected ?SalaryTypeID $salary_type_id;
    protected ?string $cost_center_id;
    protected ?string $cost_unit_id;
    protected ?float $value;
    protected ?float $differing_factor;
    protected ?float $differing_pay_change;
    protected ?string $origin;
    protected ?DateTime $accounting_month;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /**
     * @return list<string>
     */
    protected function monthFields(): array {
        return ['month_of_emergence', 'accounting_month'];
    }

    public function getID(): ?MonthlyRecordID {
        return $this->id ?? null;
    }

    public function getPersonnelNumber(): ?string {
        return $this->personnel_number ?? null;
    }

    public function getMonthOfEmergence(): ?DateTime {
        return $this->month_of_emergence ?? null;
    }

    public function getSalaryTypeID(): ?SalaryTypeID {
        return $this->salary_type_id ?? null;
    }

    public function getCostCenterID(): ?string {
        return $this->cost_center_id ?? null;
    }

    public function getCostUnitID(): ?string {
        return $this->cost_unit_id ?? null;
    }

    public function getValue(): ?float {
        return $this->value ?? null;
    }

    public function getDifferingFactor(): ?float {
        return $this->differing_factor ?? null;
    }

    public function getDifferingPayChange(): ?float {
        return $this->differing_pay_change ?? null;
    }

    public function getOrigin(): ?string {
        return $this->origin ?? null;
    }

    public function getAccountingMonth(): ?DateTime {
        return $this->accounting_month ?? null;
    }
}
