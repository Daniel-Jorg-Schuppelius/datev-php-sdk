<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AdvancePayment.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\AdvancePayments;

use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Enums\AdvancePaymentRecordType;
use Psr\Log\LoggerInterface;

class AdvancePayment extends NamedEntity {
    /** Grenzen der Accounting-Spec (OpenApiEntityContractTest vergleicht sie). */
    protected const LIMITS = [
        'eu_member_state' => ['minLength' => 2, 'maxLength' => 2],
        'eu_tax_rate' => ['min' => 0, 'max' => 99.99],
        'order_number' => ['required' => true, 'maxLength' => 30],
        'record_type' => ['minLength' => 2, 'maxLength' => 2],
        'revenue_account' => ['min' => 1, 'max' => 99999999],
        'tax_key' => ['min' => 1, 'max' => 9999],
    ];

    protected ?string $eu_member_state;
    protected ?float $eu_tax_rate;
    protected string $order_number;
    protected ?AdvancePaymentRecordType $record_type;
    protected ?int $revenue_account;
    protected ?int $tax_key;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getEuMemberState(): ?string {
        return $this->eu_member_state ?? null;
    }

    public function getEuTaxRate(): ?float {
        return $this->eu_tax_rate ?? null;
    }

    public function getOrderNumber(): ?string {
        return $this->order_number ?? null;
    }

    public function getRecordType(): ?AdvancePaymentRecordType {
        return $this->record_type ?? null;
    }

    public function getRevenueAccount(): ?int {
        return $this->revenue_account ?? null;
    }

    public function getTaxKey(): ?int {
        return $this->tax_key ?? null;
    }
}
