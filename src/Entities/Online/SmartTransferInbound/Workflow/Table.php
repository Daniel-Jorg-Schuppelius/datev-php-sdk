<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Table.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransferInbound\Workflow;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Inhalt einer Workflow-Tabelle zu einem Dokument.
 */
class Table extends NamedEntity {
    protected ?TableRows $rows;

    protected ?string $name;

    protected ?TableColumns $columns;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getRows(): ?TableRows {
        return $this->rows ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getColumns(): ?TableColumns {
        return $this->columns ?? null;
    }
}
