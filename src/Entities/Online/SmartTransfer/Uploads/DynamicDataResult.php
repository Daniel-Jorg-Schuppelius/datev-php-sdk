<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DynamicDataResult.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Uploads;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Antwort auf den Upload dynamischer Daten.
 */
class DynamicDataResult extends NamedEntity {
    protected ?string $tableName;

    protected ?int $clientId;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getTableName(): ?string {
        return $this->tableName ?? null;
    }

    public function getClientId(): ?int {
        return $this->clientId ?? null;
    }
}
