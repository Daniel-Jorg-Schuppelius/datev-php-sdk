<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AcknowledgementUser.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\AcknowledgementUsers;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class AcknowledgementUser extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected AcknowledgementUserID $id;
    protected ?string $name;
    protected ?DateTime $removed_acknowledgement;
    protected ?DateTime $acknowledged;
    protected ?bool $is_deleted;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?AcknowledgementUserID {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getRemovedAcknowledgement(): ?DateTime {
        return $this->removed_acknowledgement ?? null;
    }

    public function getAcknowledged(): ?DateTime {
        return $this->acknowledged ?? null;
    }

    public function isDeleted(): bool {
        return $this->is_deleted ?? false;
    }
}
