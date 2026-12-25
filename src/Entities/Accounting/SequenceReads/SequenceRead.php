<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SequenceRead.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\SequenceReads;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\Records\Records;
use Datev\Entities\Accounting\Sequences\SequenceID;
use Datev\Enums\{AccountingReason, AccountingRecordType};
use Datev\Enums\InspectionStatus;
use Psr\Log\LoggerInterface;

class SequenceRead extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?SequenceID $id;
    protected ?AccountingReason $accounting_reason;
    protected ?string $application_information;
    protected ?DateTime $date_from;
    protected ?DateTime $date_to;
    protected ?string $description;
    protected ?string $initials;
    protected ?bool $is_committed;
    protected ?AccountingRecordType $record_type;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?Records $accounting_records;
    protected ?string $accounting_sequence_id;
    protected ?DateTime $date_committed;
    protected ?InspectionStatus $inspection_status;
    protected ?string $mark_of_origin;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?SequenceID {
        return $this->id ?? null;
    }

    public function getAccountingSequenceId(): ?string {
        return $this->accounting_sequence_id ?? null;
    }

    public function getDateCommitted(): ?DateTime {
        return $this->date_committed ?? null;
    }

    public function getInspectionStatus(): ?InspectionStatus {
        return $this->inspection_status ?? null;
    }

    public function getMarkOfOrigin(): ?string {
        return $this->mark_of_origin ?? null;
    }

    public function getAccountingReason(): ?AccountingReason {
        return $this->accounting_reason ?? null;
    }

    public function getApplicationInformation(): ?string {
        return $this->application_information ?? null;
    }

    public function getDateFrom(): ?DateTime {
        return $this->date_from ?? null;
    }

    public function getDateTo(): ?DateTime {
        return $this->date_to ?? null;
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }

    public function getInitials(): ?string {
        return $this->initials ?? null;
    }

    public function isCommitted(): ?bool {
        return $this->is_committed ?? null;
    }

    public function getRecordType(): ?AccountingRecordType {
        return $this->record_type ?? null;
    }
}
