<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BatchResponseMessage.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\BatchResponses;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Antwort auf einen PUT mit einer Liste (schema_batch-response-message).
 */
class BatchResponseMessage extends NamedEntity {
    protected ?string $id;
    protected ?ProcessedObjects $succeeded;
    protected ?ProcessedObjects $failed;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?string {
        return $this->id ?? null;
    }

    public function getSucceeded(): ?ProcessedObjects {
        return $this->succeeded ?? null;
    }

    public function getFailed(): ?ProcessedObjects {
        return $this->failed ?? null;
    }
}
