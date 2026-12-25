<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountPosting.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\AccountPostings;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use CommonToolkit\Enums\CurrencyCode;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\AdditionalInformations\AdditionalInformations;
use Datev\Entities\Accounting\AdvancePayments\AdvancePayment;
use Datev\Entities\Accounting\CostCenters\ID\{CostCenterIDOne, CostCenterIDTwo};
use Datev\Entities\Accounting\OpenItems\OpenItem;
use Datev\Entities\Common\VAT\{EuVatID, EuVatID4CountryOfOrigin};
use Datev\Enums\{AccountingReason, AccountingRecordType, CashDiscountType, TaxationMethod};
use Psr\Log\LoggerInterface;

class AccountPosting extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?AccountPostingID $id;
    protected ?int $account_number;
    protected ?AccountingReason $accounting_reason;
    protected ?string $accounting_sequence_id;
    protected ?int $accounting_transaction_key;
    protected ?int $accounting_transaction_key49_additional_function;
    protected ?int $accounting_transaction_key49_main_function_number;
    protected ?int $accounting_transaction_key49_main_function_type;
    protected ?int $additional_functions_for_goods_and_services;
    protected ?AdditionalInformations $additional_information;
    protected ?float $amount_credit;
    protected ?float $amount_debit;
    protected ?float $amount_entered;
    protected ?AdvancePayment $advance_payment;
    protected ?string $billing_reference;
    protected ?CashDiscountType $cash_discount_type;
    protected ?int $cases_related_to_goods_and_services;
    protected ?int $contra_account_number;
    protected ?CurrencyCode $currency_code;
    protected ?CurrencyCode $currency_code_of_base_transaction_amount;
    protected ?DateTime $date;
    protected ?DateTime $date_assigned_tax_period;
    protected ?DateTime $delivery_date;
    protected ?TaxationMethod $differing_taxation_method;
    protected ?string $document_field1;
    protected ?string $document_field2;
    // Text wie 'BEDI "<GUID>"', keine GUID.
    protected ?string $document_link;
    protected ?float $eu_tax_rate;
    protected ?float $eu_tax_rate_for_country_of_origin;
    protected ?EuVatID $eu_vat_id;
    protected ?EuVatID4CountryOfOrigin $eu_vat_id_for_country_of_origin;
    protected ?float $exchange_rate;
    protected ?bool $general_reversal;
    protected ?bool $is_opening_balance_posting;
    protected ?float $kost_quantity;
    protected ?CostCenterIDOne $kost1_cost_center_id;
    protected ?CostCenterIDTwo $kost2_cost_center_id;
    protected ?OpenItem $open_item_information;
    protected ?string $mark_of_origin;
    protected ?string $posting_description;
    protected ?AccountingRecordType $record_type;
    protected ?float $tax_rate;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?AccountPostingID {
        return $this->id ?? null;
    }

    public function getAccountNumber(): ?int {
        return $this->account_number ?? null;
    }

    public function getAccountingReason(): ?AccountingReason {
        return $this->accounting_reason ?? null;
    }

    public function getAccountingSequenceID(): ?string {
        return $this->accounting_sequence_id ?? null;
    }

    public function getAccountingTransactionKey(): ?int {
        return $this->accounting_transaction_key ?? null;
    }

    public function getAccountingTransactionKey49AdditionalFunction(): ?int {
        return $this->accounting_transaction_key49_additional_function ?? null;
    }

    public function getAccountingTransactionKey49MainFunctionNumber(): ?int {
        return $this->accounting_transaction_key49_main_function_number ?? null;
    }

    public function getAccountingTransactionKey49MainFunctionType(): ?int {
        return $this->accounting_transaction_key49_main_function_type ?? null;
    }

    public function getAdditionalFunctionsForGoodsAndServices(): ?int {
        return $this->additional_functions_for_goods_and_services ?? null;
    }

    public function getAdditionalInformation(): ?AdditionalInformations {
        return $this->additional_information ?? null;
    }

    public function getAmountCredit(): ?float {
        return $this->amount_credit ?? null;
    }

    public function getAmountDebit(): ?float {
        return $this->amount_debit ?? null;
    }

    public function getAmountEntered(): ?float {
        return $this->amount_entered ?? null;
    }

    public function getAdvancePayment(): ?AdvancePayment {
        return $this->advance_payment ?? null;
    }

    public function getBillingReference(): ?string {
        return $this->billing_reference ?? null;
    }

    public function getCashDiscountType(): ?CashDiscountType {
        return $this->cash_discount_type ?? null;
    }

    public function getCasesRelatedToGoodsAndServices(): ?int {
        return $this->cases_related_to_goods_and_services ?? null;
    }

    public function getContraAccountNumber(): ?int {
        return $this->contra_account_number ?? null;
    }

    public function getCurrencyCode(): ?CurrencyCode {
        return $this->currency_code ?? null;
    }

    public function getCurrencyCodeOfBaseTransactionAmount(): ?CurrencyCode {
        return $this->currency_code_of_base_transaction_amount ?? null;
    }

    public function getDate(): ?DateTime {
        return $this->date ?? null;
    }

    public function getDateAssignedTaxPeriod(): ?DateTime {
        return $this->date_assigned_tax_period ?? null;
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

    public function isOpeningBalancePosting(): ?bool {
        return $this->is_opening_balance_posting ?? null;
    }

    public function getKostQuantity(): ?float {
        return $this->kost_quantity ?? null;
    }

    public function getKost1CostCenterID(): ?CostCenterIDOne {
        return $this->kost1_cost_center_id ?? null;
    }

    public function getKost2CostCenterID(): ?CostCenterIDTwo {
        return $this->kost2_cost_center_id ?? null;
    }

    public function getOpenItemInformation(): ?OpenItem {
        return $this->open_item_information ?? null;
    }

    public function getMarkOfOrigin(): ?string {
        return $this->mark_of_origin ?? null;
    }

    public function getPostingDescription(): ?string {
        return $this->posting_description ?? null;
    }

    public function getRecordType(): ?AccountingRecordType {
        return $this->record_type ?? null;
    }

    public function getTaxRate(): ?float {
        return $this->tax_rate ?? null;
    }
}
