<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : GroupMember.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\IdentityAndAccessManagement\Groups;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\ApiKeyAliases;
use Psr\Log\LoggerInterface;

class GroupMember extends NamedEntity {
    use ApiKeyAliases;

    protected string $value;
    protected ?string $ref;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getValue(): string {
        return $this->value;
    }

    public function getRef(): ?string {
        return $this->ref ?? null;
    }

    public static function apiKeyAliases(): array {
        return ['$ref' => 'ref'];
    }
}
