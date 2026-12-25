<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Citizen.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\Citizens;

use APIToolkit\Entities\GUID;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\PublicSector\Common\Location;
use Psr\Log\LoggerInterface;

class Citizen extends NamedEntity {
    protected ?GUID $id;
    protected ?int $account_number;
    protected ?string $registration_id;
    protected ?int $account_number_short;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $first_name;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $last_name;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $email;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $mobile_phone;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $date_of_birth;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?Location $location;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?GUID {
        return $this->id ?? null;
    }

    public function getAccountNumber(): ?int {
        return $this->account_number ?? null;
    }

    public function getRegistrationId(): ?string {
        return $this->registration_id ?? null;
    }

    public function getAccountNumberShort(): ?int {
        return $this->account_number_short ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getFirstName(): ?string {
        return $this->first_name ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getLastName(): ?string {
        return $this->last_name ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getEmail(): ?string {
        return $this->email ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getMobilePhone(): ?string {
        return $this->mobile_phone ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getDateOfBirth(): ?DateTime {
        return $this->date_of_birth ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getLocation(): ?Location {
        return $this->location ?? null;
    }
}
