<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Address.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Anschrift eines Adressaten oder einer Ehe.
 */
class Address extends NamedEntity {
    protected ?string $id;

    protected ?string $type;

    protected ?string $city;

    protected ?string $country_code;

    protected ?string $postal_code;

    protected ?string $post_office_box;

    protected ?string $street;

    protected ?string $additional_correspondence_title;

    protected ?string $additional_delivery_text1;

    protected ?string $additional_delivery_text2;

    protected ?string $additional_shipping_information;

    protected ?string $address_appendix;

    protected ?string $address_manually_edited;

    protected ?bool $is_address_manually_edited;

    protected ?bool $is_shared;

    protected ?string $note;

    protected ?string $valid_from;

    protected ?string $valid_to;

    protected ?bool $currently_valid;

    protected ?bool $is_correspondence_address;

    protected ?bool $is_debitor_address;

    protected ?bool $is_main_post_office_box_address;

    protected ?bool $is_main_street_address;

    protected ?bool $is_management_address;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getCity(): ?string {
        return $this->city ?? null;
    }

    public function getCountryCode(): ?string {
        return $this->country_code ?? null;
    }

    public function getPostalCode(): ?string {
        return $this->postal_code ?? null;
    }

    public function getPostOfficeBox(): ?string {
        return $this->post_office_box ?? null;
    }

    public function getStreet(): ?string {
        return $this->street ?? null;
    }

    public function getAdditionalCorrespondenceTitle(): ?string {
        return $this->additional_correspondence_title ?? null;
    }

    public function getAdditionalDeliveryText1(): ?string {
        return $this->additional_delivery_text1 ?? null;
    }

    public function getAdditionalDeliveryText2(): ?string {
        return $this->additional_delivery_text2 ?? null;
    }

    public function getAdditionalShippingInformation(): ?string {
        return $this->additional_shipping_information ?? null;
    }

    public function getAddressAppendix(): ?string {
        return $this->address_appendix ?? null;
    }

    public function getAddressManuallyEdited(): ?string {
        return $this->address_manually_edited ?? null;
    }

    public function isAddressManuallyEdited(): bool {
        return $this->is_address_manually_edited ?? false;
    }

    public function isShared(): bool {
        return $this->is_shared ?? false;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getValidFrom(): ?string {
        return $this->valid_from ?? null;
    }

    public function getValidTo(): ?string {
        return $this->valid_to ?? null;
    }

    public function isCurrentlyValid(): bool {
        return $this->currently_valid ?? false;
    }

    public function isCorrespondenceAddress(): bool {
        return $this->is_correspondence_address ?? false;
    }

    public function isDebitorAddress(): bool {
        return $this->is_debitor_address ?? false;
    }

    public function isMainPostOfficeBoxAddress(): bool {
        return $this->is_main_post_office_box_address ?? false;
    }

    public function isMainStreetAddress(): bool {
        return $this->is_main_street_address ?? false;
    }

    public function isManagementAddress(): bool {
        return $this->is_management_address ?? false;
    }
}
