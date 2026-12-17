<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenItem.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\AccountingDataExchange\OpenItems;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use Datev\Entities\Online\AccountingDataExchange\AccountPostings\DocumentLink;
use Psr\Log\LoggerInterface;

/**
 * Offener Posten aus dem Buchungsdatenservice (Accounting Data Exchange).
 */
class OpenItem extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?string $accountingSequenceNumber;

    protected ?int $accountNumber;

    protected ?float $amountDebit;

    protected ?float $amountCredit;

    protected ?float $amountEntered;

    protected ?int $assessmentYear;

    protected ?string $assignedDueDate;

    protected ?int $clientBankPosition;

    protected ?int $contraAccountNumber;

    protected ?string $currencyCode;

    protected ?string $date;

    protected ?string $documentField1;

    protected ?string $documentField2;

    protected ?DocumentLink $documentLink;

    protected ?string $dueDate;

    protected ?string $enforcementDate;

    protected ?float $exchangeRate;

    protected ?bool $hasDunningBlock;

    protected ?bool $hasInterestBlock;

    protected ?bool $isCleared;

    protected ?string $kost1CostCenterId;

    protected ?string $kost2CostCenterId;

    protected ?float $kostQuantity;

    protected ?string $paymentIndicator;

    protected ?string $paymentMethod;

    protected ?string $postingDescription;

    protected ?string $sepaMandateReference;

    protected ?float $taxRate;

    protected ?string $tempDunningBlock;

    protected ?int $termOfPaymentId;

    protected ?string $variousAddressId;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getAccountingSequenceNumber(): ?string {
        return $this->accountingSequenceNumber ?? null;
    }

    public function getAccountNumber(): ?int {
        return $this->accountNumber ?? null;
    }

    public function getAmountDebit(): ?Money {
        return $this->toMoney($this->amountDebit ?? null);
    }

    public function getAmountCredit(): ?Money {
        return $this->toMoney($this->amountCredit ?? null);
    }

    public function getAmountEntered(): ?Money {
        return $this->toMoney($this->amountEntered ?? null);
    }

    public function getAssessmentYear(): ?int {
        return $this->assessmentYear ?? null;
    }

    public function getAssignedDueDate(): ?string {
        return $this->assignedDueDate ?? null;
    }

    public function getClientBankPosition(): ?int {
        return $this->clientBankPosition ?? null;
    }

    public function getContraAccountNumber(): ?int {
        return $this->contraAccountNumber ?? null;
    }

    public function getCurrencyCode(): ?string {
        return $this->currencyCode ?? null;
    }

    public function getDate(): ?string {
        return $this->date ?? null;
    }

    public function getDocumentField1(): ?string {
        return $this->documentField1 ?? null;
    }

    public function getDocumentField2(): ?string {
        return $this->documentField2 ?? null;
    }

    public function getDocumentLink(): ?DocumentLink {
        return $this->documentLink ?? null;
    }

    public function getDueDate(): ?string {
        return $this->dueDate ?? null;
    }

    public function getEnforcementDate(): ?string {
        return $this->enforcementDate ?? null;
    }

    public function getExchangeRate(): ?float {
        return $this->exchangeRate ?? null;
    }

    public function hasDunningBlock(): bool {
        return $this->hasDunningBlock ?? false;
    }

    public function hasInterestBlock(): bool {
        return $this->hasInterestBlock ?? false;
    }

    public function isCleared(): bool {
        return $this->isCleared ?? false;
    }

    public function getKost1CostCenterId(): ?string {
        return $this->kost1CostCenterId ?? null;
    }

    public function getKost2CostCenterId(): ?string {
        return $this->kost2CostCenterId ?? null;
    }

    public function getKostQuantity(): ?float {
        return $this->kostQuantity ?? null;
    }

    public function getPaymentIndicator(): ?string {
        return $this->paymentIndicator ?? null;
    }

    public function getPaymentMethod(): ?string {
        return $this->paymentMethod ?? null;
    }

    public function getPostingDescription(): ?string {
        return $this->postingDescription ?? null;
    }

    public function getSepaMandateReference(): ?string {
        return $this->sepaMandateReference ?? null;
    }

    public function getTaxRate(): ?float {
        return $this->taxRate ?? null;
    }

    public function getTempDunningBlock(): ?string {
        return $this->tempDunningBlock ?? null;
    }

    public function getTermOfPaymentId(): ?int {
        return $this->termOfPaymentId ?? null;
    }

    public function getVariousAddressId(): ?string {
        return $this->variousAddressId ?? null;
    }
}
