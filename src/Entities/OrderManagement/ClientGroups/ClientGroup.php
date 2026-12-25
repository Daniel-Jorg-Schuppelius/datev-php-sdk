<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientGroup.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\OrderManagement\ClientGroups;

use APIToolkit\Entities\GUID;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\OrderManagement\IntegerID;
use Psr\Log\LoggerInterface;

class ClientGroup extends NamedEntity {
    protected ?IntegerID $id;
    protected ?GUID $client_id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $client_number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $client_name;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?GUID $group_id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $group_number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $group_name;
    protected ?string $client_group;
    protected ?string $client_group_name;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?GUID {
        return $this->id ?? null;
    }

    public function getClientID(): ?GUID {
        return $this->client_id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getClientNumber(): ?string {
        return $this->client_number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getClientName(): ?string {
        return $this->client_name ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getGroupID(): ?GUID {
        return $this->group_id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getGroupNumber(): ?string {
        return $this->group_number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getGroupName(): ?string {
        return $this->group_name ?? null;
    }

    public function getClientGroup(): ?string {
        return $this->client_group ?? null;
    }

    public function getClientGroupName(): ?string {
        return $this->client_group_name ?? null;
    }
}
