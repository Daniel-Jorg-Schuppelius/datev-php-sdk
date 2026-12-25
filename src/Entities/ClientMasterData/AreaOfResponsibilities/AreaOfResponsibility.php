<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AreaOfResponsibility.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\ClientMasterData\AreaOfResponsibilities;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Enums\Status;
use Psr\Log\LoggerInterface;

class AreaOfResponsibility extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?AreaOfResponsibilityID $id;
    protected ?string $name;
    protected ?string $description;
    protected ?bool $standard;
    protected ?Status $status;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?AreaOfResponsibilityID {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }

    public function isStandard(): bool {
        return $this->standard ?? false;
    }

    public function getStatus(): ?Status {
        return $this->status ?? null;
    }
}
