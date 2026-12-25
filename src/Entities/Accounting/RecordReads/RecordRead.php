<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : RecordRead.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\RecordReads;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\Enums\CurrencyCode;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\AdditionalInformations\AdditionalInformations;
use Datev\Entities\Accounting\AdvancePayments\AdvancePayment;
use Datev\Entities\Accounting\CostCenters\ID\{CostCenterIDOne, CostCenterIDTwo};
use Datev\Entities\Common\VariousAddressID;
use Datev\Entities\Common\VAT\{EuVatID, EuVatID4CountryOfOrigin};
use Datev\Enums\{CashDiscountType, DebitCredit, InspectionStatus, PaymentMethod, TaxationMethod};
use Psr\Log\LoggerInterface;

class RecordRead extends NamedEntity implements IdentifiableNamedEntityInterface {
    use MoneyAccessorTrait;

    protected ?RecordReadID $id;
    protected ?int $accounting_transaction_key;
    protected ?int $account_number;
    protected ?AdditionalInformations $additional_information;
    protected ?AdvancePayment $advance_payment;
    protected ?float $amount;
    protected ?int $assessment_year;
    protected ?DateTime $assigned_due_date;
    protected ?string $billing_reference;
    protected ?int $business_partner_bank_position;
    protected ?float $cash_discount;
    protected ?CashDiscountType $cash_discount_type;
    protected ?int $circumstance_type;
    protected ?int $contra_account_number;
    protected ?CurrencyCode $currency_code;
    protected ?DateTime $date;
    protected ?DebitCredit $debit_credit_identifier;
    protected ?DateTime $delivery_date;
    protected ?TaxationMethod $differing_taxation_method;
    protected ?string $document_field1;
    protected ?string $document_field2;
    // Text wie 'BEDI "<GUID>"', keine GUID.
    protected ?string $document_link;
    protected ?DateTime $due_date;
    protected ?float $eu_tax_rate;
    protected ?float $eu_tax_rate_for_country_of_origin;
    protected ?EuVatID $eu_vat_id;
    protected ?EuVatID4CountryOfOrigin $eu_vat_id_for_country_of_origin;
    protected ?float $exchange_rate;
    protected ?bool $general_reversal;
    protected ?bool $has_cash_discount_block;
    protected ?bool $has_dunning_block;
    protected ?bool $has_interest_block;
    protected ?InspectionStatus $inspection_status;
    protected ?CostCenterIDOne $kost1_cost_center_id;
    protected ?CostCenterIDTwo $kost2_cost_center_id;
    protected ?DateTime $kost_date;
    protected ?float $kost_quantity;
    protected ?PaymentMethod $payment_method;
    protected ?string $posting_description;
    protected ?int $quantity;
    protected ?string $receivable_type_id;
    protected ?float $selectable_tax_rate;
    protected ?string $sepa_mandate_reference;
    protected ?DateTime $temp_dunning_block;
    protected ?VariousAddressID $various_address_id;
    protected ?float $weight;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?RecordReadID {
        return $this->id ?? null;
    }

    public function getAccountingTransactionKey(): ?int {
        return $this->accounting_transaction_key ?? null;
    }

    public function getAccountNumber(): ?int {
        return $this->account_number ?? null;
    }

    public function getAdditionalInformation(): ?AdditionalInformations {
        return $this->additional_information ?? null;
    }

    public function getAdvancePayment(): ?AdvancePayment {
        return $this->advance_payment ?? null;
    }

    public function getAmount(): ?Money {
        return $this->toMoney($this->amount ?? null);
    }

    public function getAssessmentYear(): ?int {
        return $this->assessment_year ?? null;
    }

    public function getAssignedDueDate(): ?DateTime {
        return $this->assigned_due_date ?? null;
    }

    public function getBillingReference(): ?string {
        return $this->billing_reference ?? null;
    }

    public function getBusinessPartnerBankPosition(): ?int {
        return $this->business_partner_bank_position ?? null;
    }

    public function getCashDiscount(): ?float {
        return $this->cash_discount ?? null;
    }

    public function getCashDiscountType(): ?CashDiscountType {
        return $this->cash_discount_type ?? null;
    }

    public function getCircumstanceType(): ?int {
        return $this->circumstance_type ?? null;
    }

    public function getContraAccountNumber(): ?int {
        return $this->contra_account_number ?? null;
    }

    public function getCurrencyCode(): ?CurrencyCode {
        return $this->currency_code ?? null;
    }

    public function getDate(): ?DateTime {
        return $this->date ?? null;
    }

    public function getDebitCreditIdentifier(): ?DebitCredit {
        return $this->debit_credit_identifier ?? null;
    }

    public function getDeliveryDate(): ?DateTime {
        return $this->delivery_date ?? null;
    }

    public function getDifferingTaxationMethod(): ?TaxationMethod {
        return $this->differing_taxation_method ?? null;
    }

    public function getDocumentField1(): ?string {
        return $this->document_field1 ?? null;
    }

    public function getDocumentField2(): ?string {
        return $this->document_field2 ?? null;
    }

    public function getDocumentLink(): ?string {
        return $this->document_link ?? null;
    }

    public function getDueDate(): ?DateTime {
        return $this->due_date ?? null;
    }

    public function getEuTaxRate(): ?float {
        return $this->eu_tax_rate ?? null;
    }

    public function getEuTaxRateForCountryOfOrigin(): ?float {
        return $this->eu_tax_rate_for_country_of_origin ?? null;
    }

    public function getEuVatID(): ?EuVatID {
        return $this->eu_vat_id ?? null;
    }

    public function getEuVatIdForCountryOfOrigin(): ?EuVatID4CountryOfOrigin {
        return $this->eu_vat_id_for_country_of_origin ?? null;
    }

    public function getExchangeRate(): ?float {
        return $this->exchange_rate ?? null;
    }

    public function isGeneralReversal(): ?bool {
        return $this->general_reversal ?? null;
    }

    public function hasCashDiscountBlock(): ?bool {
        return $this->has_cash_discount_block ?? null;
    }

    public function hasDunningBlock(): ?bool {
        return $this->has_dunning_block ?? null;
    }

    public function hasInterestBlock(): ?bool {
        return $this->has_interest_block ?? null;
    }

    public function getInspectionStatus(): ?InspectionStatus {
        return $this->inspection_status ?? null;
    }

    public function getKost1CostCenterID(): ?CostCenterIDOne {
        return $this->kost1_cost_center_id ?? null;
    }

    public function getKost2CostCenterID(): ?CostCenterIDTwo {
        return $this->kost2_cost_center_id ?? null;
    }

    public function getKostDate(): ?DateTime {
        return $this->kost_date ?? null;
    }

    public function getKostQuantity(): ?float {
        return $this->kost_quantity ?? null;
    }

    public function getPaymentMethod(): ?PaymentMethod {
        return $this->payment_method ?? null;
    }

    public function getPostingDescription(): ?string {
        return $this->posting_description ?? null;
    }

    public function getQuantity(): ?int {
        return $this->quantity ?? null;
    }

    public function getReceivableTypeID(): ?string {
        return $this->receivable_type_id ?? null;
    }

    public function getSelectableTaxRate(): ?float {
        return $this->selectable_tax_rate ?? null;
    }

    public function getSepaMandateReference(): ?string {
        return $this->sepa_mandate_reference ?? null;
    }

    public function getTempDunningBlock(): ?DateTime {
        return $this->temp_dunning_block ?? null;
    }

    public function getVariousAddressID(): ?VariousAddressID {
        return $this->various_address_id ?? null;
    }

    public function getWeight(): ?float {
        return $this->weight ?? null;
    }
}
