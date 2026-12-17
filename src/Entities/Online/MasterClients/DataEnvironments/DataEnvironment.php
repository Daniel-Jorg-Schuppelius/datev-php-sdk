<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DataEnvironment.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\DataEnvironments;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Datenbestand mit Organisationen und Betrieben.
 */
class DataEnvironment extends NamedEntity {
    protected ?string $label;

    protected ?int $number;

    protected ?int $business_partner_id;

    protected ?string $org_id;

    protected ?int $consultant_number;

    protected ?string $address_country;

    protected ?int $client_number_maximum_number_of_digits;

    protected ?int $client_number_start;

    protected ?Organizations $organizations;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getLabel(): ?string {
        return $this->label ?? null;
    }

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getBusinessPartnerId(): ?int {
        return $this->business_partner_id ?? null;
    }

    public function getOrgId(): ?string {
        return $this->org_id ?? null;
    }

    public function getConsultantNumber(): ?int {
        return $this->consultant_number ?? null;
    }

    public function getAddressCountry(): ?string {
        return $this->address_country ?? null;
    }

    public function getClientNumberMaximumNumberOfDigits(): ?int {
        return $this->client_number_maximum_number_of_digits ?? null;
    }

    public function getClientNumberStart(): ?int {
        return $this->client_number_start ?? null;
    }

    public function getOrganizations(): ?Organizations {
        return $this->organizations ?? null;
    }
}
