<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IndividualDatumRecord.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\Data\Individual;

use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class IndividualDatumRecord extends NamedEntity {
    use DateOnlyFormat;
    use MoneyAccessorTrait;

    protected ?string $long_field_name;
    protected ?string $short_field_name;
    protected ?DateTime $date;
    protected ?float $amount;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getLongFieldName(): ?string {
        return $this->long_field_name ?? null;
    }

    public function getShortFieldName(): ?string {
        return $this->short_field_name ?? null;
    }

    public function getDate(): ?DateTime {
        return $this->date ?? null;
    }

    public function getAmount(): ?Money {
        return $this->toMoney($this->amount ?? null);
    }
}
