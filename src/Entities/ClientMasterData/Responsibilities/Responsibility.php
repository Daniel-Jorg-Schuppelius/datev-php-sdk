<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Responsibility.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\ClientMasterData\Responsibilities;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use APIToolkit\Entities\GUID;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Enums\Status;
use Psr\Log\LoggerInterface;

class Responsibility extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?ResponsibilityID $id;
    protected ?AreaOfResponsibilityID $area_of_responsibility_id;
    protected ?string $area_of_responsibility_name;
    protected ?GUID $employee_id;
    protected ?string $employee_display_name;
    protected ?int $employee_number;
    protected ?Status $employee_status;
    protected ?GUID $client_id;
    protected ?string $client_name;
    protected ?int $client_number;
    protected ?Status $client_status;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?ResponsibilityID {
        return $this->id ?? null;
    }

    public function getAreaOfResponsibilityID(): ?AreaOfResponsibilityID {
        return $this->area_of_responsibility_id ?? null;
    }

    public function getAreaOfResponsibilityName(): ?string {
        return $this->area_of_responsibility_name ?? null;
    }

    public function getEmployeeID(): ?GUID {
        return $this->employee_id ?? null;
    }

    public function getEmployeeDisplayName(): ?string {
        return $this->employee_display_name ?? null;
    }

    public function getEmployeeNumber(): ?int {
        return $this->employee_number ?? null;
    }

    public function getEmployeeStatus(): ?Status {
        return $this->employee_status ?? null;
    }

    public function getClientID(): ?GUID {
        return $this->client_id ?? null;
    }

    public function getClientName(): ?string {
        return $this->client_name ?? null;
    }

    public function getClientNumber(): ?int {
        return $this->client_number ?? null;
    }

    public function getClientStatus(): ?Status {
        return $this->client_status ?? null;
    }
}
