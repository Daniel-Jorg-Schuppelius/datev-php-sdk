<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Address.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Common\Addresses;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class Address extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?AddressID $id;
    protected ?string $street;
    protected ?string $city;
    protected ?string $postal_code;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?AddressID {
        return $this->id ?? null;
    }

    public function getStreet(): ?string {
        return $this->street ?? null;
    }

    public function getCity(): ?string {
        return $this->city ?? null;
    }

    public function getPostalCode(): ?string {
        return $this->postal_code ?? null;
    }

    public function getFullAddress(): string {
        $city = trim($this->getPostalCode() . ' ' . $this->getCity());

        return implode(', ', array_filter([$this->getStreet(), $city], static fn (?string $part): bool => $part !== null && $part !== ''));
    }
}
