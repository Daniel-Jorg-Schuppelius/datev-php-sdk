<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BusinessPartner.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\OrgInfos;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Geschäftspartner (Berater, Mandant oder Nichtmitglied).
 */
class BusinessPartner extends NamedEntity {
    protected ?string $name;

    protected ?int $number;

    protected ?string $type;

    protected ?bool $is_home;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function isHome(): bool {
        return $this->is_home ?? false;
    }
}
