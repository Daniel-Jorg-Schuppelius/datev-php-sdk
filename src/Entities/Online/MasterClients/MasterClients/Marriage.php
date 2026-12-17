<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Marriage.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Ehe bzw. Lebenspartnerschaft zweier Adressaten.
 */
class Marriage extends NamedEntity {
    protected ?string $id;

    protected ?string $is_addressee_id;

    protected ?string $has_addressee_id;

    protected ?string $complimentary_close;

    protected ?string $correspondence_title;

    protected ?int $matrimonial_property_regime;

    protected ?string $name;

    protected ?string $salutation;

    protected ?string $status;

    protected ?string $surrogate_name;

    protected ?string $timestamp;

    protected ?BankAccounts $bank_accounts;

    protected ?Communications $communications;

    protected ?Addresses $shared_addresses;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getIsAddresseeId(): ?string {
        return $this->is_addressee_id ?? null;
    }

    public function getHasAddresseeId(): ?string {
        return $this->has_addressee_id ?? null;
    }

    public function getComplimentaryClose(): ?string {
        return $this->complimentary_close ?? null;
    }

    public function getCorrespondenceTitle(): ?string {
        return $this->correspondence_title ?? null;
    }

    public function getMatrimonialPropertyRegime(): ?int {
        return $this->matrimonial_property_regime ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getSalutation(): ?string {
        return $this->salutation ?? null;
    }

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    public function getSurrogateName(): ?string {
        return $this->surrogate_name ?? null;
    }

    public function getTimestamp(): ?string {
        return $this->timestamp ?? null;
    }

    public function getBankAccounts(): ?BankAccounts {
        return $this->bank_accounts ?? null;
    }

    public function getCommunications(): ?Communications {
        return $this->communications ?? null;
    }

    public function getSharedAddresses(): ?Addresses {
        return $this->shared_addresses ?? null;
    }
}
