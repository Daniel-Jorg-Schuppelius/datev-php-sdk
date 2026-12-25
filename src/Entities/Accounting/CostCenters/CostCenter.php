<?php
/*
 * Created on   : Sun Nov 03 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostCenter.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\CostCenters;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\CostCenterProperties\CostCenterProperties;
use Datev\Entities\Accounting\CostRates\CostRates;
use Datev\Entities\Common\EmailAddress;
use Psr\Log\LoggerInterface;

class CostCenter extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?CostCenterID $id;
    protected ?CostCenterProperties $properties;
    protected ?CostRates $cost_rates;
    protected ?DateTime $creation_date;
    protected ?DateTime $date_last_modification;
    protected ?EmailAddress $email;
    protected ?string $long_name;
    protected ?string $note;
    protected ?string $short_name;
    protected ?DateTime $postable_from;
    protected ?DateTime $postable_to;
    protected ?string $reference_value;
    protected ?string $responsible;
    protected ?string $city_code;
    protected ?string $city;
    protected ?string $street;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?CostCenterID {
        return $this->id ?? null;
    }

    public function getProperties(): ?CostCenterProperties {
        return $this->properties ?? null;
    }

    public function getCostRates(): ?CostRates {
        return $this->cost_rates ?? null;
    }

    public function getCreationDate(): ?DateTime {
        return $this->creation_date ?? null;
    }

    public function getDateLastModification(): ?DateTime {
        return $this->date_last_modification ?? null;
    }

    public function getEmail(): ?EmailAddress {
        return $this->email ?? null;
    }

    public function getLongName(): ?string {
        return $this->long_name ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getShortName(): ?string {
        return $this->short_name ?? null;
    }

    public function getPostableFrom(): ?DateTime {
        return $this->postable_from ?? null;
    }

    public function getPostableTo(): ?DateTime {
        return $this->postable_to ?? null;
    }

    public function getReferenceValue(): ?string {
        return $this->reference_value ?? null;
    }

    public function getResponsible(): ?string {
        return $this->responsible ?? null;
    }

    public function getCityCode(): ?string {
        return $this->city_code ?? null;
    }

    public function getCity(): ?string {
        return $this->city ?? null;
    }

    public function getStreet(): ?string {
        return $this->street ?? null;
    }
}
