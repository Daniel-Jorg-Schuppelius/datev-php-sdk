<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Sequence.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\Sequences;

use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\Records\Records;
use Datev\Enums\{AccountingReason, AccountingRecordType};
use Psr\Log\LoggerInterface;

class Sequence extends NamedEntity {
    /** Grenzen der Accounting-Spec (OpenApiEntityContractTest vergleicht sie). */
    protected const LIMITS = [
        'application_information' => ['maxLength' => 496],
        'date_from' => ['required' => true],
        'date_to' => ['required' => true],
        'description' => ['maxLength' => 30],
        'initials' => ['maxLength' => 2],
    ];

    protected ?AccountingReason $accounting_reason;
    protected ?string $application_information;
    protected DateTime $date_from;
    protected DateTime $date_to;
    protected ?string $description;
    protected ?string $initials;
    protected ?bool $is_committed;
    protected ?AccountingRecordType $record_type;
    protected ?Records $accounting_records;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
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

    public function getAccountingRecords(): ?Records {
        return $this->accounting_records ?? null;
    }
}
