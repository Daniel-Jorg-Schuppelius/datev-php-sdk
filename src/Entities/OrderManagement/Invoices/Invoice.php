<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Invoice.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\OrderManagement\Invoices;

use APIToolkit\Entities\GUID;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class Invoice extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?int $id;
    protected ?InvoiceID $invoice_id;
    protected ?int $accounting_year;
    protected ?int $invoice_number;
    protected ?DateTime $date_of_invoice;
    protected ?DateTime $document_date;
    protected ?DateTime $performance_date;
    protected ?float $gross_amount;
    protected ?float $net_amount;
    protected ?float $vat_amount;
    protected ?float $fees;
    protected ?float $expenses;
    protected ?float $advance;
    protected ?GUID $organization_id;
    protected ?GUID $establishment_id;
    protected ?GUID $client_id;
    protected ?string $origin_flag;
    protected ?string $invoice_type;
    protected ?bool $cancellation_flag;
    protected ?string $e_invoice_delivery;
    protected ?SubInvoices $sub_invoices;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?int {
        return $this->id ?? null;
    }

    public function getInvoiceID(): ?InvoiceID {
        return $this->invoice_id ?? null;
    }

    public function getAccountingYear(): ?int {
        return $this->accounting_year ?? null;
    }

    public function getInvoiceNumber(): ?int {
        return $this->invoice_number ?? null;
    }

    public function getDateOfInvoice(): ?DateTime {
        return $this->date_of_invoice ?? null;
    }

    public function getGrossAmount(): ?Money {
        return $this->toMoney($this->gross_amount ?? null);
    }

    public function getNetAmount(): ?Money {
        return $this->toMoney($this->net_amount ?? null);
    }

    public function getVatAmount(): ?Money {
        return $this->toMoney($this->vat_amount ?? null);
    }

    public function getClientID(): ?GUID {
        return $this->client_id ?? null;
    }

    public function getInvoiceType(): ?string {
        return $this->invoice_type ?? null;
    }

    public function isCancellation(): ?bool {
        return $this->cancellation_flag ?? null;
    }

    public function getEInvoiceDelivery(): ?string {
        return $this->e_invoice_delivery ?? null;
    }

    public function getSubInvoices(): ?SubInvoices {
        return $this->sub_invoices ?? null;
    }

    public function getDocumentDate(): ?DateTime {
        return $this->document_date ?? null;
    }

    public function getPerformanceDate(): ?DateTime {
        return $this->performance_date ?? null;
    }

    public function getFees(): ?Money {
        return $this->toMoney($this->fees ?? null);
    }

    public function getExpenses(): ?Money {
        return $this->toMoney($this->expenses ?? null);
    }

    public function getAdvance(): ?Money {
        return $this->toMoney($this->advance ?? null);
    }

    public function getOrganizationId(): ?GUID {
        return $this->organization_id ?? null;
    }

    public function getEstablishmentId(): ?GUID {
        return $this->establishment_id ?? null;
    }

    public function getOriginFlag(): ?string {
        return $this->origin_flag ?? null;
    }
}
