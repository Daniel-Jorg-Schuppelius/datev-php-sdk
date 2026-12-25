<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Client.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\Clients;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use Datev\Entities\Common\Clients\Client as CommonClient;
use Datev\Entities\Common\ConsultantNumber;
use Datev\Entities\Payroll\CostCenters\CostCenters;
use Datev\Entities\Payroll\CostUnits\CostUnits;
use Datev\Entities\Payroll\Departments\Departments;
use Datev\Entities\Payroll\Employees\Accountable\AccountableEmployees;
use Datev\Entities\Payroll\Employees\Employees;
use Datev\Entities\Payroll\Employees\Groups\Accountings\EmployeeGroupAccountings;
use Datev\Entities\Payroll\Employees\Groups\EmployeeGroups;
use Datev\Entities\Payroll\FinancialAccountings\FinancialAccounting;
use Datev\Entities\Payroll\ReasonsForAbsence\ReasonsForAbsence;
use Datev\Entities\Payroll\Salaries\SalaryTypes\SalaryTypes;
use Datev\Entities\Payroll\WorkingHours\WorkingHours;
use Psr\Log\LoggerInterface;

class Client extends CommonClient {
    protected ?ConsultantNumber $consultant_number;
    protected ?AccountableEmployees $accountable_employees;
    protected ?CostCenters $cost_centers;
    protected ?CostUnits $cost_units;
    protected ?Departments $departments;
    protected ?EmployeeGroups $employee_group;
    protected ?EmployeeGroupAccountings $employee_group_accountings;
    protected ?Employees $employees;
    protected ?FinancialAccounting $financial_accounting;
    protected ?ReasonsForAbsence $reasons_for_absence;
    protected ?SalaryTypes $salary_types;
    protected ?WorkingHours $working_hours;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getConsultantNumber(): ?ConsultantNumber {
        return $this->consultant_number ?? null;
    }

    public function getAccountableEmployees(): ?AccountableEmployees {
        return $this->accountable_employees ?? null;
    }

    public function getCostCenters(): ?CostCenters {
        return $this->cost_centers ?? null;
    }

    public function getCostUnits(): ?CostUnits {
        return $this->cost_units ?? null;
    }

    public function getDepartments(): ?Departments {
        return $this->departments ?? null;
    }

    public function getEmployeeGroup(): ?EmployeeGroups {
        return $this->employee_group ?? null;
    }

    public function getEmployeeGroupAccountings(): ?EmployeeGroupAccountings {
        return $this->employee_group_accountings ?? null;
    }

    /** @deprecated Siehe getEmployeeGroupAccountings(). */
    public function getEmployeeGroupAccounting(): ?EmployeeGroupAccountings {
        return $this->getEmployeeGroupAccountings();
    }

    /**
     * Bis 1.4.1 hieß das Feld `employee_group_accounting`; die Spec kennt nur die Mehrzahl.
     *
     * @param array<string, mixed>|object $data
     */
    public function setData(array|object $data): NamedEntityInterface {
        $data = (array) $data;
        if (array_key_exists('employee_group_accounting', $data)) {
            $data['employee_group_accountings'] ??= $data['employee_group_accounting'];
            unset($data['employee_group_accounting']);
        }

        return parent::setData($data);
    }

    public function getEmployees(): ?Employees {
        return $this->employees ?? null;
    }

    public function getFinancialAccounting(): ?FinancialAccounting {
        return $this->financial_accounting ?? null;
    }

    public function getReasonsForAbsence(): ?ReasonsForAbsence {
        return $this->reasons_for_absence ?? null;
    }

    public function getSalaryTypes(): ?SalaryTypes {
        return $this->salary_types ?? null;
    }

    public function getWorkingHours(): ?WorkingHours {
        return $this->working_hours ?? null;
    }
}
