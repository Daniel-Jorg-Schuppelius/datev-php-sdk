<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : LegalRepresentativeOfNaturalPerson.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Gesetzlicher Vertreter einer natürlichen Person.
 */
class LegalRepresentativeOfNaturalPerson extends NamedEntity {
    protected ?string $id;

    protected ?string $display_name;

    protected ?string $addressee_id;

    protected ?string $note;

    protected ?string $explanation;

    protected ?string $valid_from;

    protected ?string $valid_to;

    protected ?bool $currently_valid;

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

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getExplanation(): ?string {
        return $this->explanation ?? null;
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
}
