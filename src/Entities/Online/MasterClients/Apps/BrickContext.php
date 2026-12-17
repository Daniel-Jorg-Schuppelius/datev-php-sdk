<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BrickContext.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\Apps;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Kontext mit den freigeschalteten Bausteinen der App.
 */
class BrickContext extends NamedEntity {
    protected ?string $key;

    /** @var list<string>|null */
    protected ?array $bricks;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getKey(): ?string {
        return $this->key ?? null;
    }

    /**
     * @return list<string>
     */
    public function getBricks(): array {
        return $this->bricks ?? [];
    }
}
