<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientInfo.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MyTaxIncomeTaxDocuments\Clients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Mandant von DATEV Meine Steuern (Einkommensteuer-Belege).
 */
class ClientInfo extends NamedEntity {
    protected ?string $client_id;

    protected ?string $client_name;

    protected ?string $client_lueid;

    protected ?string $client_zmoid;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getClientId(): ?string {
        return $this->client_id ?? null;
    }

    public function getClientName(): ?string {
        return $this->client_name ?? null;
    }

    public function getClientLueid(): ?string {
        return $this->client_lueid ?? null;
    }

    public function getClientZmoid(): ?string {
        return $this->client_zmoid ?? null;
    }
}
