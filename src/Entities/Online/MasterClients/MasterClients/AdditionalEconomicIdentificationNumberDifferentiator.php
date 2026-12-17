<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AdditionalEconomicIdentificationNumberDifferentiator.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Weiteres Unterscheidungsmerkmal zur Wirtschafts-Identifikationsnummer.
 */
class AdditionalEconomicIdentificationNumberDifferentiator extends NamedEntity {
    protected ?string $id;

    protected ?string $note;

    protected ?string $economic_identification_number_differentiator;

    protected ?string $relationship_id;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getEconomicIdentificationNumberDifferentiator(): ?string {
        return $this->economic_identification_number_differentiator ?? null;
    }

    public function getRelationshipId(): ?string {
        return $this->relationship_id ?? null;
    }
}
