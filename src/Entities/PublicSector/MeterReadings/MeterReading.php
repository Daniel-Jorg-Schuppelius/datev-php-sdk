<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MeterReading.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\MeterReadings;

use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class MeterReading extends NamedEntity {
    use DateOnlyFormat;
    use MoneyAccessorTrait;

    protected ?string $id;
    protected ?DateTime $date;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $reading_date;
    protected ?int $date_serial_number;
    protected ?float $value;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $reading_value;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $reading_reason;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?bool $is_estimated;
    protected ?float $consumption;
    protected ?string $relevance;
    protected ?string $sign;
    protected ?string $reason;
    protected ?bool $overrun;
    protected ?bool $reverse_running;
    protected ?bool $initialised;
    protected ?string $reader;
    protected ?string $comment_for_notification;
    protected ?string $comment;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?string {
        return $this->id ?? null;
    }

    public function getDate(): ?DateTime {
        return $this->date ?? null;
    }

    public function getValue(): ?float {
        return $this->value ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getReadingValue(): ?float {
        return $this->reading_value ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getReadingDate(): ?DateTime {
        return $this->reading_date ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getReadingReason(): ?string {
        return $this->reading_reason ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getIsEstimated(): ?bool {
        return $this->is_estimated ?? null;
    }

    public function getConsumption(): ?Money {
        return $this->toMoney($this->consumption ?? null);
    }

    public function getRelevance(): ?string {
        return $this->relevance ?? null;
    }

    public function getSign(): ?string {
        return $this->sign ?? null;
    }

    public function getReason(): ?string {
        return $this->reason ?? null;
    }

    public function getReader(): ?string {
        return $this->reader ?? null;
    }

    public function isOverrun(): ?bool {
        return $this->overrun ?? null;
    }

    public function getDateSerialNumber(): ?int {
        return $this->date_serial_number ?? null;
    }

    public function isReverseRunning(): ?bool {
        return $this->reverse_running ?? null;
    }

    public function isInitialised(): ?bool {
        return $this->initialised ?? null;
    }

    public function getCommentForNotification(): ?string {
        return $this->comment_for_notification ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }
}
