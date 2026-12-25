<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : VocationalTraining.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\VocationalTrainings;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class VocationalTraining extends NamedEntity implements IdentifiableNamedEntityInterface {
    use DateOnlyFormat;
    use MoneyAccessorTrait;

    protected ?VocationalTrainingID $id;
    protected ?string $personnel_number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $amount;
    protected ?DateTime $start;
    protected ?DateTime $expected_end;
    protected ?DateTime $actual_end;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?VocationalTrainingID {
        return $this->id ?? null;
    }

    public function getPersonnelNumber(): ?string {
        return $this->personnel_number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getAmount(): ?Money {
        return $this->toMoney($this->amount ?? null);
    }

    public function getStart(): ?DateTime {
        return $this->start ?? null;
    }

    public function getExpectedEnd(): ?DateTime {
        return $this->expected_end ?? null;
    }

    public function getActualEnd(): ?DateTime {
        return $this->actual_end ?? null;
    }
}
