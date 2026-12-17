<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : InvoiceRecipient.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Rechnungsempfänger des Mandanten.
 */
class InvoiceRecipient extends NamedEntity {
    protected ?string $id;

    protected ?string $display_name;

    protected ?string $addressee_id;

    protected ?string $marriage_id;

    protected ?AddressReferences $billing_addresses;

    protected ?InvoiceRecipientEmails $billing_emails;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getDisplayName(): ?string {
        return $this->display_name ?? null;
    }

    public function getAddresseeId(): ?string {
        return $this->addressee_id ?? null;
    }

    public function getMarriageId(): ?string {
        return $this->marriage_id ?? null;
    }

    public function getBillingAddresses(): ?AddressReferences {
        return $this->billing_addresses ?? null;
    }

    public function getBillingEmails(): ?InvoiceRecipientEmails {
        return $this->billing_emails ?? null;
    }
}
