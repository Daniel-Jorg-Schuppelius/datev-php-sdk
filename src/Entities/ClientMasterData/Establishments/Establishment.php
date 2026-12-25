<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Establishment.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\ClientMasterData\Establishments;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Datev\Entities\ClientMasterData\ShortNames\ShortName;
use Datev\Enums\Status;
use Psr\Log\LoggerInterface;

class Establishment extends NamedEntity implements IdentifiableNamedEntityInterface {
    use DateOnlyFormat;

    protected ?EstablishmentID $id;
    protected ?string $name;
    protected ?int $number;
    protected ?ShortName $short_name;
    protected ?Status $status;
    protected ?DateTime $timestamp;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?EstablishmentID {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getShortName(): ?ShortName {
        return $this->short_name ?? null;
    }

    public function getStatus(): ?Status {
        return $this->status ?? null;
    }

    public function getTimestamp(): ?DateTime {
        return $this->timestamp ?? null;
    }
}
