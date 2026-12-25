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

namespace Datev\Entities\Diagnostics\Domains;

use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class Domain extends NamedEntity {
    protected ?string $Key;
    protected ?string $Value;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getKey(): ?string {
        return $this->Key ?? null;
    }

    public function getValue(): ?string {
        return $this->Value ?? null;
    }
}
