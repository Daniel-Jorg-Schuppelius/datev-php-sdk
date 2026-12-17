<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Child.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Kind eines Adressaten.
 */
class Child extends NamedEntity {
    protected ?string $id;

    protected ?string $display_name;

    protected ?string $natural_person_id;

    protected ?string $relationship_to_child;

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

    public function getNaturalPersonId(): ?string {
        return $this->natural_person_id ?? null;
    }

    public function getRelationshipToChild(): ?string {
        return $this->relationship_to_child ?? null;
    }
}
