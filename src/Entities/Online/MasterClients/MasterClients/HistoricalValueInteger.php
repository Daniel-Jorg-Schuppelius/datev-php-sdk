<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HistoricalValueInteger.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Ganzzahl mit Gültigkeitsbeginn (historisierter Wert).
 */
class HistoricalValueInteger extends NamedEntity {
    protected ?int $value;

    protected ?string $valid_from;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getValue(): ?int {
        return $this->value ?? null;
    }

    public function getValidFrom(): ?string {
        return $this->valid_from ?? null;
    }
}
