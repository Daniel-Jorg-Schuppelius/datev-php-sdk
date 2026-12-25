<?php
/*
 * Created on   : Wed Nov 11 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BaseAccountOpenItem.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\OpenItems;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use CommonToolkit\Enums\CurrencyCode;
use DateTime;
use Datev\Entities\Accounting\AdditionalInformations\AdditionalInformations;
use Datev\Entities\Accounting\CostCenters\ID\{CostCenterIDOne, CostCenterIDTwo};
use Datev\Enums\{DebitCredit, EvidenceType};
use Psr\Log\LoggerInterface;

/**
 * Gemeinsame Felder der Personenkonten-Posten aus /accounts-receivable und
 * /accounts-payable. Erbt von OpenItem, damit bisherige Typangaben der
 * Endpunkte gültig bleiben.
 */
abstract class BaseAccountOpenItem extends OpenItem implements IdentifiableNamedEntityInterface {
    protected ?OpenItemID $id;
    protected ?string $accounting_sequence_id;
    protected ?int $account_number;
    protected ?AdditionalInformations $additional_information;
    protected ?float $amount_debit;
    protected ?float $amount_credit;
    protected ?float $amount_entered;
    protected ?int $client_bank_position;
    protected ?int $contra_account_number;
    protected ?CurrencyCode $currency_code;
    protected ?DateTime $date;
    protected ?DebitCredit $debit_credit_identifier;
    protected ?string $document_field1;
    protected ?string $document_field2;
    // Kein GUID: der Beleglink kommt als Text wie 'BEDI "<GUID>"'.
    protected ?string $document_link;
    protected ?int $due_days;
    protected ?EvidenceType $evidence_type;
    protected ?float $exchange_rate;
    protected ?bool $is_cleared;
    protected ?bool $is_condensed;
    protected ?CostCenterIDOne $kost1_cost_center_id;
    protected ?CostCenterIDTwo $kost2_cost_center_id;
    protected ?float $kost_quantity;
    protected ?string $minor_difference;
    protected ?float $open_balance_of_item;
    protected ?string $open_item_indicator;
    protected ?string $open_item_number;
    protected ?string $payment_indicator;
    protected ?string $posting_description;
    protected ?int $posting_record_number;
    protected ?string $receivables_type_id;
    protected ?float $tax_rate;
    protected ?DateTime $temp_dunning_block;
    protected ?int $term_of_payment_id;

    /**
     * Anders als die Angaben zum Offenen Posten einer Kontobuchung (OpenItem) führt die Spec
     * hier alle Datumsfelder als Zeitpunkt.
     *
     * @return array<string, mixed>
     */
    protected function getArray(bool $asStringValues = false, bool $dateAsStringValues = true, string $dateFormat = DateTime::RFC3339_EXTENDED): array {
        return parent::getArray($asStringValues, $dateAsStringValues, $dateFormat);
    }

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?OpenItemID {
        return $this->id ?? null;
    }

    public function getAccountingSequenceID(): ?string {
        return $this->accounting_sequence_id ?? null;
    }

    public function getAccountNumber(): ?int {
        return $this->account_number ?? null;
    }

    public function getAdditionalInformation(): ?AdditionalInformations {
        return $this->additional_information ?? null;
    }

    public function getAmountDebit(): ?float {
        return $this->amount_debit ?? null;
    }

    public function getAmountCredit(): ?float {
        return $this->amount_credit ?? null;
    }

    public function getAmountEntered(): ?float {
        return $this->amount_entered ?? null;
    }

    public function getClientBankPosition(): ?int {
        return $this->client_bank_position ?? null;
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

    public function getDocumentField1(): ?string {
        return $this->document_field1 ?? null;
    }

    public function getDocumentField2(): ?string {
        return $this->document_field2 ?? null;
    }

    public function getDocumentLink(): ?string {
        return $this->document_link ?? null;
    }

    public function getDueDays(): ?int {
        return $this->due_days ?? null;
    }

    public function getEvidenceType(): ?EvidenceType {
        return $this->evidence_type ?? null;
    }

    public function getExchangeRate(): ?float {
        return $this->exchange_rate ?? null;
    }

    public function isCleared(): ?bool {
        return $this->is_cleared ?? null;
    }

    public function isCondensed(): ?bool {
        return $this->is_condensed ?? null;
    }

    public function getKost1CostCenterID(): ?CostCenterIDOne {
        return $this->kost1_cost_center_id ?? null;
    }

    public function getKost2CostCenterID(): ?CostCenterIDTwo {
        return $this->kost2_cost_center_id ?? null;
    }

    public function getKostQuantity(): ?float {
        return $this->kost_quantity ?? null;
    }

    public function getMinorDifference(): ?string {
        return $this->minor_difference ?? null;
    }

    public function getOpenBalanceOfItem(): ?float {
        return $this->open_balance_of_item ?? null;
    }

    public function getOpenItemIndicator(): ?string {
        return $this->open_item_indicator ?? null;
    }

    public function getOpenItemNumber(): ?string {
        return $this->open_item_number ?? null;
    }

    public function getPaymentIndicator(): ?string {
        return $this->payment_indicator ?? null;
    }

    public function getPostingDescription(): ?string {
        return $this->posting_description ?? null;
    }

    public function getPostingRecordNumber(): ?int {
        return $this->posting_record_number ?? null;
    }

    public function getReceivablesTypeID(): ?string {
        return $this->receivables_type_id ?? null;
    }

    public function getTaxRate(): ?float {
        return $this->tax_rate ?? null;
    }

    public function getTempDunningBlock(): ?DateTime {
        return $this->temp_dunning_block ?? null;
    }

    public function getTermOfPaymentID(): ?int {
        return $this->term_of_payment_id ?? null;
    }
}
