<?php
/*
 * Created on   : Sat Nov 02 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Statistic.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\Statistics;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class Statistic extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?StatisticID $id;
    protected ?int $count_of_accounting_journal;
    protected ?int $count_of_accounting_prima_nota;
    protected ?int $month;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?StatisticID {
        return $this->id ?? null;
    }

    public function getCountOfAccountingJournal(): ?int {
        return $this->count_of_accounting_journal ?? null;
    }

    public function getCountOfAccountingPrimaNota(): ?int {
        return $this->count_of_accounting_prima_nota ?? null;
    }

    public function getMonth(): ?int {
        return $this->month ?? null;
    }
}
