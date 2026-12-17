<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : InboxMetadata.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\TraffiqxInvoice\InboxDocuments;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use Psr\Log\LoggerInterface;

/**
 * Metadaten einer Eingangsrechnung.
 */
class InboxMetadata extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?string $invoice_date;

    protected ?string $invoice_number;

    protected ?float $gross_total;

    protected ?string $currency_code;

    protected ?string $seller_name;

    protected ?string $buyer_name;

    protected ?string $invoice_type;

    protected ?string $document_format;

    protected ?string $date_of_receipt;

    protected ?bool $en_16931_compliant;

    protected ?bool $downloaded;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getInvoiceDate(): ?string {
        return $this->invoice_date ?? null;
    }

    public function getInvoiceNumber(): ?string {
        return $this->invoice_number ?? null;
    }

    public function getGrossTotal(): ?Money {
        return $this->toMoney($this->gross_total ?? null);
    }

    public function getCurrencyCode(): ?string {
        return $this->currency_code ?? null;
    }

    public function getSellerName(): ?string {
        return $this->seller_name ?? null;
    }

    public function getBuyerName(): ?string {
        return $this->buyer_name ?? null;
    }

    public function getInvoiceType(): ?string {
        return $this->invoice_type ?? null;
    }

    public function getDocumentFormat(): ?string {
        return $this->document_format ?? null;
    }

    public function getDateOfReceipt(): ?string {
        return $this->date_of_receipt ?? null;
    }

    public function isEn16931Compliant(): bool {
        return $this->en_16931_compliant ?? false;
    }

    public function isDownloaded(): bool {
        return $this->downloaded ?? false;
    }
}
