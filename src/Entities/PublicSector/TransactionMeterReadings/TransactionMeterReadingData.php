<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TransactionMeterReadingData.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\TransactionMeterReadings;

use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class TransactionMeterReadingData extends NamedEntity {
    use DateOnlyFormat;

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $meter_id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $identification_number;
    protected ?DateTime $date;
    protected ?float $value;
    protected ?string $relevance;
    protected ?string $sign;
    protected ?string $reason;
    protected ?bool $overrun;
    protected ?bool $reverse_running;
    protected ?bool $initialised;
    protected ?string $reader;
    protected ?string $comment_for_notification;
    protected ?string $comment;
    protected ?string $id;
    protected ?int $date_serial_number;
    protected ?float $consumption;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getMeterId(): ?string {
        return $this->meter_id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getIDentificationNumber(): ?string {
        return $this->identification_number ?? null;
    }

    public function getDate(): ?DateTime {
        return $this->date ?? null;
    }

    public function getValue(): ?float {
        return $this->value ?? null;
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

    public function getOverrun(): ?bool {
        return $this->overrun ?? null;
    }

    public function getReverseRunning(): ?bool {
        return $this->reverse_running ?? null;
    }

    public function getInitialised(): ?bool {
        return $this->initialised ?? null;
    }

    public function getReader(): ?string {
        return $this->reader ?? null;
    }

    public function getCommentForNotification(): ?string {
        return $this->comment_for_notification ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getDateSerialNumber(): ?int {
        return $this->date_serial_number ?? null;
    }

    public function getConsumption(): ?float {
        return $this->consumption ?? null;
    }
}
