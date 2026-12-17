<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ContactPerson.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Ansprechpartner eines Adressaten.
 */
class ContactPerson extends NamedEntity {
    protected ?string $id;

    protected ?string $display_name;

    protected ?string $addressee_id;

    protected ?string $department;

    protected ?string $function;

    protected ?string $note;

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

    public function getDepartment(): ?string {
        return $this->department ?? null;
    }

    public function getFunction(): ?string {
        return $this->function ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }
}
