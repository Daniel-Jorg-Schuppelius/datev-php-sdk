<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountingRecord.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\HrExports\AccountingRecords;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use Psr\Log\LoggerInterface;

/**
 * Lohnbuchungssatz eines Arbeitnehmers (nur LODAS).
 */
class AccountingRecord extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?int $consultantNumber;

    protected ?int $clientNumber;

    protected ?int $personnelNumber;

    protected ?string $documentField2;

    protected ?string $accountingText;

    protected ?int $contraAccount;

    protected ?string $payrollAccountingMonth;

    protected ?string $accountingRecordType;

    protected ?int $account;

    protected ?string $costUnit;

    protected ?string $costCenter;

    protected ?int $accountingRecordNumber;

    protected ?string $accountGroup;

    protected ?int $netPaymentReferenceWageType;

    protected ?string $employeeGroup;

    protected ?string $contributionType;

    protected ?string $pensionType;

    protected ?string $sequenceNumber;

    protected ?float $usedTime;

    protected ?string $recalculationMonth;

    protected ?float $paidHours;

    protected ?float $producedUnits;

    protected ?float $hours;

    protected ?float $amount;

    protected ?string $operationNumber;

    protected ?string $machineNumber;

    protected ?string $orderNumber;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getConsultantNumber(): ?int {
        return $this->consultantNumber ?? null;
    }

    public function getClientNumber(): ?int {
        return $this->clientNumber ?? null;
    }

    public function getPersonnelNumber(): ?int {
        return $this->personnelNumber ?? null;
    }

    public function getDocumentField2(): ?string {
        return $this->documentField2 ?? null;
    }

    public function getAccountingText(): ?string {
        return $this->accountingText ?? null;
    }

    public function getContraAccount(): ?int {
        return $this->contraAccount ?? null;
    }

    public function getPayrollAccountingMonth(): ?string {
        return $this->payrollAccountingMonth ?? null;
    }

    public function getAccountingRecordType(): ?string {
        return $this->accountingRecordType ?? null;
    }

    public function getAccount(): ?int {
        return $this->account ?? null;
    }

    public function getCostUnit(): ?string {
        return $this->costUnit ?? null;
    }

    public function getCostCenter(): ?string {
        return $this->costCenter ?? null;
    }

    public function getAccountingRecordNumber(): ?int {
        return $this->accountingRecordNumber ?? null;
    }

    public function getAccountGroup(): ?string {
        return $this->accountGroup ?? null;
    }

    public function getNetPaymentReferenceWageType(): ?int {
        return $this->netPaymentReferenceWageType ?? null;
    }

    public function getEmployeeGroup(): ?string {
        return $this->employeeGroup ?? null;
    }

    public function getContributionType(): ?string {
        return $this->contributionType ?? null;
    }

    public function getPensionType(): ?string {
        return $this->pensionType ?? null;
    }

    public function getSequenceNumber(): ?string {
        return $this->sequenceNumber ?? null;
    }

    public function getUsedTime(): ?float {
        return $this->usedTime ?? null;
    }

    public function getRecalculationMonth(): ?string {
        return $this->recalculationMonth ?? null;
    }

    public function getPaidHours(): ?float {
        return $this->paidHours ?? null;
    }

    public function getProducedUnits(): ?float {
        return $this->producedUnits ?? null;
    }

    public function getHours(): ?float {
        return $this->hours ?? null;
    }

    public function getAmount(): ?Money {
        return $this->toMoney($this->amount ?? null);
    }

    public function getOperationNumber(): ?string {
        return $this->operationNumber ?? null;
    }

    public function getMachineNumber(): ?string {
        return $this->machineNumber ?? null;
    }

    public function getOrderNumber(): ?string {
        return $this->orderNumber ?? null;
    }
}
