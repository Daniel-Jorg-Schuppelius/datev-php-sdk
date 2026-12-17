<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OutboxMetadata.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\TraffiqxInvoice\OutboxDocuments;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use Psr\Log\LoggerInterface;

/**
 * Metadaten einer versandten Rechnung.
 */
class OutboxMetadata extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?string $invoice_date;

    protected ?string $invoice_number;

    protected ?float $gross_total;

    protected ?string $currency_code;

    protected ?string $seller_name;

    protected ?string $buyer_name;

    protected ?string $invoice_type;

    protected ?string $document_format;

    protected ?string $send_date;

    protected ?DeliveryChannel $delivery_channel;

    protected ?DocumentStatus $status;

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

    public function getSendDate(): ?string {
        return $this->send_date ?? null;
    }

    public function getDeliveryChannel(): ?DeliveryChannel {
        return $this->delivery_channel ?? null;
    }

    public function getStatus(): ?DocumentStatus {
        return $this->status ?? null;
    }
}
