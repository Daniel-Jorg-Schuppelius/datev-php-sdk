<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Record.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\Records;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\Enums\CurrencyCode;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\AdditionalInformations\AdditionalInformations;
use Datev\Entities\Accounting\AdvancePayments\AdvancePayment;
use Datev\Entities\Accounting\CostCenters\ID\{CostCenterIDOne, CostCenterIDTwo};
use Datev\Entities\Common\VAT\{EuVatID, EuVatID4CountryOfOrigin};
use Datev\Enums\{BVVPosition, CashDiscountType, DebitCredit, PaymentMethod, TaxationMethod};
use Psr\Log\LoggerInterface;

class Record extends NamedEntity {
    use MoneyAccessorTrait;

    /** Grenzen der Accounting-Spec (OpenApiEntityContractTest vergleicht sie). */
    protected const LIMITS = [
        'accounting_transaction_key' => ['min' => 1, 'max' => 9999],
        'account_number' => ['required' => true, 'min' => 1, 'max' => 999999999],
        'additional_functions_for_goods_and_services' => ['min' => 0, 'max' => 999],
        'amount' => ['min' => 0.01, 'max' => 9999999999.99, 'scale' => 2],
        'business_partner_bank_position' => ['min' => 1, 'max' => 999],
        'cases_related_to_goods_and_services' => ['min' => 1, 'max' => 999],
        'cash_discount' => ['min' => 0.01, 'max' => 99999999.99, 'scale' => 2],
        'contra_account_number' => ['min' => 1, 'max' => 999999999],
        'currency_code' => ['minLength' => 3, 'maxLength' => 3],
        'document_field1' => ['maxLength' => 36],
        'document_field2' => ['maxLength' => 12],
        'document_link' => ['maxLength' => 210],
        'document_system' => ['minLength' => 4, 'maxLength' => 4],
        'eu_tax_rate' => ['min' => 0.01, 'max' => 99.99],
        'eu_tax_rate_for_country_of_origin' => ['min' => 0.01, 'max' => 99.99],
        'eu_vat_id' => ['maxLength' => 15],
        'eu_vat_id_for_country_of_origin' => ['maxLength' => 15],
        'exchange_rate' => ['min' => 0.000001, 'max' => 99999.999999],
        'kost1_cost_center_id' => ['maxLength' => 36],
        'kost2_cost_center_id' => ['maxLength' => 36],
        'kost_quantity' => ['min' => 0, 'max' => 999999999999.9999],
        'posting_description' => ['maxLength' => 60],
        'quantity' => ['min' => -99999999, 'max' => 99999999],
        'receivable_type_id' => ['maxLength' => 10],
        'selectable_tax_rate' => ['min' => 0, 'max' => 99.99],
        'sepa_mandate_reference' => ['maxLength' => 35],
        'various_address_id' => ['maxLength' => 9],
        'weight' => ['min' => 0, 'max' => 99999999.99],
    ];

    protected ?int $accounting_transaction_key;
    protected ?int $accounting_transaction_key49_additional_function;
    protected ?int $accounting_transaction_key49_main_function_number;
    protected ?int $accounting_transaction_key49_main_function_type;
    protected ?int $account_number;
    protected ?int $additional_functions_for_goods_and_services;
    protected ?AdditionalInformations $additional_information;
    protected ?AdvancePayment $advance_payment;
    protected ?float $amount;
    protected ?int $assessment_year;
    protected ?DateTime $assigned_due_date;
    protected ?int $business_partner_bank_position;
    protected ?BVVPosition $bvv_position;
    protected ?int $cases_related_to_goods_and_services;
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
    protected ?string $document_link;
    protected ?string $document_system;
    protected ?float $eu_tax_rate;
    protected ?float $eu_tax_rate_for_country_of_origin;
    protected ?EuVatID $eu_vat_id;
    protected ?EuVatID4CountryOfOrigin $eu_vat_id_for_country_of_origin;
    protected ?float $exchange_rate;
    protected ?bool $general_reversal;
    protected ?bool $has_cash_discount_block;
    protected ?bool $has_dunning_block;
    protected ?bool $has_interest_block;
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
    protected ?string $various_address_id;
    protected ?float $weight;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /**
     * Bis 1.3.1 hieß das Feld `debit_credit`; DATEV kennt nur
     * `debit_credit_identifier` und buchte ohne es immer „S“.
     *
     * @param array<string, mixed>|object $data
     */
    public function setData(array|object $data): NamedEntityInterface {
        if (is_object($data)) {
            $data = (array) $data;
        }

        if (array_key_exists('debit_credit', $data) && !array_key_exists('debit_credit_identifier', $data)) {
            $data['debit_credit_identifier'] = $data['debit_credit'];
        }
        unset($data['debit_credit']);

        return parent::setData($data);
    }

    public function getDebitCreditIdentifier(): ?DebitCredit {
        return $this->debit_credit_identifier ?? null;
    }

    public function getPostingDescription(): ?string {
        return $this->posting_description ?? null;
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

    public function getAccountNumber(): ?int {
        return $this->account_number ?? null;
    }

    public function getAdditionalFunctionsForGoodsAndServices(): ?int {
        return $this->additional_functions_for_goods_and_services ?? null;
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

    public function getBusinessPartnerBankPosition(): ?int {
        return $this->business_partner_bank_position ?? null;
    }

    public function getBvvPosition(): ?BVVPosition {
        return $this->bvv_position ?? null;
    }

    public function getCasesRelatedToGoodsAndServices(): ?int {
        return $this->cases_related_to_goods_and_services ?? null;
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

    public function getDocumentSystem(): ?string {
        return $this->document_system ?? null;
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

    public function getVariousAddressID(): ?string {
        return $this->various_address_id ?? null;
    }

    public function getWeight(): ?float {
        return $this->weight ?? null;
    }
}
