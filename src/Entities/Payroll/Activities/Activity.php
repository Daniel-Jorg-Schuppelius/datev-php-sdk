<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Activity.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\Activities;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class Activity extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?ActivityID $id;
    protected ?string $activity_type;
    protected ?string $employee_type;
    protected ?string $job_title;
    protected ?string $occupational_title;
    protected ?string $job_carried_out;
    protected ?string $contractual_structure;
    protected ?string $highest_level_of_education;
    protected ?string $highest_level_of_professional_training;
    protected ?string $personnel_leasing;
    protected ?string $individual_cost_center_id;
    protected ?string $individual_cost_unit_id;
    protected ?float $weekly_working_hours;
    protected ?float $allocation_of_working_hours_monday;
    protected ?float $allocation_of_working_hours_tuesday;
    protected ?float $allocation_of_working_hours_wednesday;
    protected ?float $allocation_of_working_hours_thursday;
    protected ?float $allocation_of_working_hours_friday;
    protected ?float $allocation_of_working_hours_saturday;
    protected ?float $allocation_of_working_hours_sunday;
    protected ?float $average_working_hours;
    protected ?string $form_of_remuneration;
    protected ?int $number_of_business_unit;
    protected ?string $department;
    protected ?int $employee_group_accounting;
    protected ?int $employee_group_financial_accounting;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?ActivityID {
        return $this->id ?? null;
    }

    public function getActivityType(): ?string {
        return $this->activity_type ?? null;
    }

    public function getEmployeeType(): ?string {
        return $this->employee_type ?? null;
    }

    public function getJobTitle(): ?string {
        return $this->job_title ?? null;
    }

    public function getOccupationalTitle(): ?string {
        return $this->occupational_title ?? null;
    }

    public function getJobCarriedOut(): ?string {
        return $this->job_carried_out ?? null;
    }

    public function getContractualStructure(): ?string {
        return $this->contractual_structure ?? null;
    }

    public function getHighestLevelOfEducation(): ?string {
        return $this->highest_level_of_education ?? null;
    }

    public function getHighestLevelOfProfessionalTraining(): ?string {
        return $this->highest_level_of_professional_training ?? null;
    }

    public function getPersonnelLeasing(): ?string {
        return $this->personnel_leasing ?? null;
    }

    public function getIndividualCostCenterID(): ?string {
        return $this->individual_cost_center_id ?? null;
    }

    public function getIndividualCostUnitID(): ?string {
        return $this->individual_cost_unit_id ?? null;
    }

    public function getWeeklyWorkingHours(): ?float {
        return $this->weekly_working_hours ?? null;
    }

    public function getAllocationOfWorkingHoursMonday(): ?float {
        return $this->allocation_of_working_hours_monday ?? null;
    }

    public function getAllocationOfWorkingHoursTuesday(): ?float {
        return $this->allocation_of_working_hours_tuesday ?? null;
    }

    public function getAllocationOfWorkingHoursWednesday(): ?float {
        return $this->allocation_of_working_hours_wednesday ?? null;
    }

    public function getAllocationOfWorkingHoursThursday(): ?float {
        return $this->allocation_of_working_hours_thursday ?? null;
    }

    public function getAllocationOfWorkingHoursFriday(): ?float {
        return $this->allocation_of_working_hours_friday ?? null;
    }

    public function getAllocationOfWorkingHoursSaturday(): ?float {
        return $this->allocation_of_working_hours_saturday ?? null;
    }

    public function getAllocationOfWorkingHoursSunday(): ?float {
        return $this->allocation_of_working_hours_sunday ?? null;
    }

    public function getAverageWorkingHours(): ?float {
        return $this->average_working_hours ?? null;
    }

    public function getFormOfRemuneration(): ?string {
        return $this->form_of_remuneration ?? null;
    }

    public function getNumberOfBusinessUnit(): ?int {
        return $this->number_of_business_unit ?? null;
    }

    public function getDepartment(): ?string {
        return $this->department ?? null;
    }

    public function getEmployeeGroupAccounting(): ?int {
        return $this->employee_group_accounting ?? null;
    }

    public function getEmployeeGroupFinancialAccounting(): ?int {
        return $this->employee_group_financial_accounting ?? null;
    }
}
