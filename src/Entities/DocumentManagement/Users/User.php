<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : User.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\Users;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class User extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected UserID $id;
    protected ?string $name;
    protected ?bool $is_deleted;
    protected ?bool $is_user_group;

    /**
     * @param string|array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        if (is_string($data)) {
            $this->id = new UserID("00000000-0000-0000-0000-000000000000", $logger);
            $this->name = $data;
        } else {
            parent::__construct($data, $logger);
        }
    }

    public function getID(): ?UserID {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function isDeleted(): bool {
        return $this->is_deleted ?? false;
    }

    public function isUserGroup(): bool {
        return $this->is_user_group ?? false;
    }
}
