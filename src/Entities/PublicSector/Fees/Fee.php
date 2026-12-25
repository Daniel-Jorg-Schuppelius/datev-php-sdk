<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Fee.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\Fees;

use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Datev\Entities\PublicSector\Common\{Location, PaymentMethod};
use Psr\Log\LoggerInterface;

class Fee extends NamedEntity {
    use DateOnlyFormat;

    protected ?int $id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $fee_name;
    protected ?string $type_name;
    protected ?string $type_shortname;
    protected ?string $reference_number;
    protected ?DateTime $start_date;
    protected ?DateTime $end_date;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $date_from;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $date_to;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $fee_type;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $invoice_recipient;
    protected ?string $comment;
    protected ?string $notification_address_id;
    protected ?string $notification_type;
    protected ?Location $location;
    protected ?PaymentMethod $payment_method;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?int {
        return $this->id ?? null;
    }

    public function getTypeName(): ?string {
        return $this->type_name ?? null;
    }

    public function getTypeShortname(): ?string {
        return $this->type_shortname ?? null;
    }

    public function getReferenceNumber(): ?string {
        return $this->reference_number ?? null;
    }

    public function getStartDate(): ?DateTime {
        return $this->start_date ?? null;
    }

    public function getEndDate(): ?DateTime {
        return $this->end_date ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getFeeName(): ?string {
        return $this->fee_name ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getFeeType(): ?string {
        return $this->fee_type ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getInvoiceRecipient(): ?string {
        return $this->invoice_recipient ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }

    public function getLocation(): ?Location {
        return $this->location ?? null;
    }

    public function getPaymentMethod(): ?PaymentMethod {
        return $this->payment_method ?? null;
    }

    public function getNotificationAddressID(): ?string {
        return $this->notification_address_id ?? null;
    }

    public function getNotificationType(): ?string {
        return $this->notification_type ?? null;
    }
}
