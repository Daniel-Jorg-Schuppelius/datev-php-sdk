<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Domain.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\Domains;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\DocumentManagement\CorrespondencePartners\CorrespondencePartner;
use Datev\Entities\DocumentManagement\Folders\Folders;
use Psr\Log\LoggerInterface;

class Domain extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected DomainID $id;
    protected ?CorrespondencePartner $correspondence_partner;
    protected ?Folders $folders;
    protected ?bool $is_selected;
    protected ?string $name;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?DomainID {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getCorrespondencePartner(): ?CorrespondencePartner {
        return $this->correspondence_partner ?? null;
    }

    public function getFolders(): ?Folders {
        return $this->folders ?? null;
    }

    public function isSelected(): bool {
        return $this->is_selected ?? false;
    }
}
