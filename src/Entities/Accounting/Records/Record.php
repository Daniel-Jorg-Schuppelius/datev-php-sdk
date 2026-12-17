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

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use CommonToolkit\Enums\CurrencyCode;
use DateTime;
use Datev\Entities\Accounting\AdditionalInformations\AdditionalInformations;
use Datev\Entities\Accounting\AdvancePayments\AdvancePayment;
use Datev\Entities\Accounting\CostCenters\ID\{CostCenterIDOne, CostCenterIDTwo};
use Datev\Entities\Common\VAT\{EuVatID, EuVatID4CountryOfOrigin};
use Datev\Enums\{BVVPosition, CashDiscountType, DebitCredit, PaymentMethod, TaxationMethod};
use Psr\Log\LoggerInterface;

class Record extends NamedEntity {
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
}
