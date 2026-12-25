<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenItem.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\OpenItems;

use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Datev\Entities\Common\VariousAddressID;
use Datev\Enums\PaymentMethod;
use Psr\Log\LoggerInterface;

class OpenItem extends NamedEntity {
    use DateOnlyFormat;

    protected ?int $assessment_year;
    protected ?DateTime $assigned_due_date;
    protected ?int $business_partner_bank_position;
    protected ?int $circumstance_type;
    protected ?DateTime $due_date;
    protected ?bool $has_dunning_block;
    protected ?bool $has_interest_block;
    protected ?PaymentMethod $payment_method;
    protected ?string $receivable_type_id;
    protected ?string $sepa_mandate_reference;
    protected ?VariousAddressID $various_address_id;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getAssessmentYear(): ?int {
        return $this->assessment_year ?? null;
    }

    public function getAssignedDueDate(): ?DateTime {
        return $this->assigned_due_date ?? null;
    }

    public function getBusinessPartnerBankPosition(): ?int {
        return $this->business_partner_bank_position ?? null;
    }

    public function getCircumstanceType(): ?int {
        return $this->circumstance_type ?? null;
    }

    public function getDueDate(): ?DateTime {
        return $this->due_date ?? null;
    }

    public function hasDunningBlock(): ?bool {
        return $this->has_dunning_block ?? null;
    }

    public function hasInterestBlock(): ?bool {
        return $this->has_interest_block ?? null;
    }

    public function getPaymentMethod(): ?PaymentMethod {
        return $this->payment_method ?? null;
    }

    public function getReceivableTypeID(): ?string {
        return $this->receivable_type_id ?? null;
    }

    public function getSepaMandateReference(): ?string {
        return $this->sepa_mandate_reference ?? null;
    }

    public function getVariousAddressID(): ?VariousAddressID {
        return $this->various_address_id ?? null;
    }
}
