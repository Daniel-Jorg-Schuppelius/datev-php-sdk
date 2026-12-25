<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Due.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\Dues;

use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class Due extends NamedEntity {
    use DateOnlyFormat;
    use MoneyAccessorTrait;

    protected ?DateTime $assessment_period;
    protected ?DateTime $date;
    protected ?float $amount;
    protected ?float $tax_percentage;
    protected ?float $tax_amount;
    protected ?string $supplementary_work;
    protected ?DateTime $notification_date;
    protected ?string $notification_number;
    protected ?string $tariff_caption;
    protected ?string $tariff_additional_caption;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getAssessmentPeriod(): ?DateTime {
        return $this->assessment_period ?? null;
    }

    public function getDate(): ?DateTime {
        return $this->date ?? null;
    }

    public function getAmount(): ?Money {
        return $this->toMoney($this->amount ?? null);
    }

    public function getTaxPercentage(): ?float {
        return $this->tax_percentage ?? null;
    }

    public function getTaxAmount(): ?Money {
        return $this->toMoney($this->tax_amount ?? null);
    }

    public function getNotificationNumber(): ?string {
        return $this->notification_number ?? null;
    }

    public function getTariffCaption(): ?string {
        return $this->tariff_caption ?? null;
    }

    public function getSupplementaryWork(): ?string {
        return $this->supplementary_work ?? null;
    }

    public function getNotificationDate(): ?DateTime {
        return $this->notification_date ?? null;
    }

    public function getTariffAdditionalCaption(): ?string {
        return $this->tariff_additional_caption ?? null;
    }
}
