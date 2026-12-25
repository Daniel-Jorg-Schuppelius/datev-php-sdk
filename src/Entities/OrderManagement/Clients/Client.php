<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Client.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\OrderManagement\Clients;

use APIToolkit\Entities\GUID;
use Datev\Entities\Common\Clients\Client as CommonClient;
use Psr\Log\LoggerInterface;

class Client extends CommonClient {
    protected ?string $client_number;
    protected ?string $client_name;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?GUID $organization_id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?GUID $establishment_id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?bool $isactive;
    protected ?string $client_id;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getClientNumber(): ?string {
        return $this->client_number ?? null;
    }

    public function getClientName(): ?string {
        return $this->client_name ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getOrganizationID(): ?GUID {
        return $this->organization_id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getEstablishmentID(): ?GUID {
        return $this->establishment_id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function isActive(): ?bool {
        return $this->isactive ?? null;
    }

    public function getClientId(): ?string {
        return $this->client_id ?? null;
    }
}
