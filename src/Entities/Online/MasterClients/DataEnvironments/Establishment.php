<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Establishment.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\DataEnvironments;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Betrieb einer Organisation.
 */
class Establishment extends NamedEntity {
    protected ?string $id;

    protected ?string $name;

    protected ?string $short_name;

    protected ?int $number;

    protected ?string $status;

    protected ?string $consultant_zmo_id;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getShortName(): ?string {
        return $this->short_name ?? null;
    }

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    public function getConsultantZmoId(): ?string {
        return $this->consultant_zmo_id ?? null;
    }
}
