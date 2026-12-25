<?php
/*
 * Created on   : Sun Nov 03 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostRate.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\CostRates;

use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class CostRate extends NamedEntity {
    protected ?int $valid_from;
    protected ?int $valid_to;
    protected ?float $rate;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getValidFrom(): ?int {
        return $this->valid_from ?? null;
    }

    public function getValidTo(): ?int {
        return $this->valid_to ?? null;
    }

    public function getRate(): ?float {
        return $this->rate ?? null;
    }
}
