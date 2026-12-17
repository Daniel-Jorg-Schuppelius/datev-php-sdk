<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : LegalRepresentativeOfCompany.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Gesetzlicher Vertreter eines Unternehmens.
 */
class LegalRepresentativeOfCompany extends NamedEntity {
    protected ?string $id;

    protected ?string $display_name;

    protected ?string $addressee_id;

    protected ?string $date_of_waiver;

    protected ?bool $display_in_tax_form;

    protected ?bool $is_authorized_officer;

    protected ?string $note;

    protected ?string $type_of_representation;

    protected ?string $valid_from;

    protected ?string $valid_to;

    protected ?bool $currently_valid;

    protected ?bool $waiver_of_para181bgb;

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

    public function getDateOfWaiver(): ?string {
        return $this->date_of_waiver ?? null;
    }

    public function isDisplayInTaxForm(): bool {
        return $this->display_in_tax_form ?? false;
    }

    public function isAuthorizedOfficer(): bool {
        return $this->is_authorized_officer ?? false;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getTypeOfRepresentation(): ?string {
        return $this->type_of_representation ?? null;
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

    public function isWaiverOfPara181bgb(): bool {
        return $this->waiver_of_para181bgb ?? false;
    }
}
