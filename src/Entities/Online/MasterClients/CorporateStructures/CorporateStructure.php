<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CorporateStructure.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\CorporateStructures;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Organisation und Betrieb, denen ein Mandant zugeordnet ist.
 */
class CorporateStructure extends NamedEntity {
    protected ?string $organization_name;

    protected ?int $organization_number;

    protected ?string $establishment_name;

    protected ?int $establishment_number;

    protected ?string $establishment_short_name;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getOrganizationName(): ?string {
        return $this->organization_name ?? null;
    }

    public function getOrganizationNumber(): ?int {
        return $this->organization_number ?? null;
    }

    public function getEstablishmentName(): ?string {
        return $this->establishment_name ?? null;
    }

    public function getEstablishmentNumber(): ?int {
        return $this->establishment_number ?? null;
    }

    public function getEstablishmentShortName(): ?string {
        return $this->establishment_short_name ?? null;
    }
}
