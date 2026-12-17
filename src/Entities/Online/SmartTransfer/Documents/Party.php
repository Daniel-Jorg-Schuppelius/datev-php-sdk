<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Party.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Documents;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Absender oder Empfänger eines Dokuments (PartyModel bzw. Party).
 */
class Party extends NamedEntity {
    protected ?int $id;

    protected ?string $name;

    protected ?string $street;

    protected ?string $zip;

    protected ?string $city;

    protected ?string $addressNameLine1;

    protected ?string $addressNameLine2;

    protected ?string $addressNameLine3;

    protected ?string $eMail;

    protected ?string $country;

    protected ?string $vatId;

    protected ?string $taxId;

    protected ?string $iln;

    protected ?bool $isRegistered;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getStreet(): ?string {
        return $this->street ?? null;
    }

    public function getZip(): ?string {
        return $this->zip ?? null;
    }

    public function getCity(): ?string {
        return $this->city ?? null;
    }

    public function getAddressNameLine1(): ?string {
        return $this->addressNameLine1 ?? null;
    }

    public function getAddressNameLine2(): ?string {
        return $this->addressNameLine2 ?? null;
    }

    public function getAddressNameLine3(): ?string {
        return $this->addressNameLine3 ?? null;
    }

    public function getEmail(): ?string {
        return $this->eMail ?? null;
    }

    public function getCountry(): ?string {
        return $this->country ?? null;
    }

    public function getVatId(): ?string {
        return $this->vatId ?? null;
    }

    public function getTaxId(): ?string {
        return $this->taxId ?? null;
    }

    public function getIln(): ?string {
        return $this->iln ?? null;
    }

    public function isRegistered(): bool {
        return $this->isRegistered ?? false;
    }
}
