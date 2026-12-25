<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostSequence.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\CostSequences;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class CostSequence extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected CostSequenceID $id;
    protected ?string $description;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $date_from;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $date_to;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $initials;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?bool $is_committed;
    protected ?string $accounting_reason;
    protected ?int $month;
    protected ?DateTime $processed_at;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?CostSequenceID {
        return $this->id ?? null;
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getDateFrom(): ?DateTime {
        return $this->date_from ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getDateTo(): ?DateTime {
        return $this->date_to ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getInitials(): ?string {
        return $this->initials ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function isCommitted(): ?bool {
        return $this->is_committed ?? null;
    }

    public function getAccountingReason(): ?string {
        return $this->accounting_reason ?? null;
    }

    public function getMonth(): ?int {
        return $this->month ?? null;
    }

    public function getProcessedAt(): ?DateTime {
        return $this->processed_at ?? null;
    }
}
