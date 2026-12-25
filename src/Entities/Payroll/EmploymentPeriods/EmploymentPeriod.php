<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmploymentPeriod.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\EmploymentPeriods;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class EmploymentPeriod extends NamedEntity implements IdentifiableNamedEntityInterface {
    use DateOnlyFormat;

    protected ?EmploymentPeriodID $id;
    protected ?string $personnel_number;
    protected ?DateTime $date_of_commencement_of_employment;
    protected ?DateTime $date_of_termination_of_employment;
    protected ?DateTime $date_of_death;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?EmploymentPeriodID {
        return $this->id ?? null;
    }

    public function getPersonnelNumber(): ?string {
        return $this->personnel_number ?? null;
    }

    public function getDateOfCommencementOfEmployment(): ?DateTime {
        return $this->date_of_commencement_of_employment ?? null;
    }

    public function getDateOfTerminationOfEmployment(): ?DateTime {
        return $this->date_of_termination_of_employment ?? null;
    }

    public function getDateOfDeath(): ?DateTime {
        return $this->date_of_death ?? null;
    }
}
