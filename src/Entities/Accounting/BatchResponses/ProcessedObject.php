<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ProcessedObject.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\BatchResponses;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Common\AdditionalMessages\AdditionalMessages;
use Psr\Log\LoggerInterface;

/**
 * Ein Satz der gesendeten Liste (schema_datev.succeeded bzw. schema_datev.failed, gleich aufgebaut).
 */
class ProcessedObject extends NamedEntity {
    protected ?string $id;
    protected ?string $index;
    protected ?AdditionalMessages $additional_messages;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?string {
        return $this->id ?? null;
    }

    /**
     * Position des Satzes in der gesendeten Liste; die Spec führt sie als Text.
     */
    public function getIndex(): ?string {
        return $this->index ?? null;
    }

    public function getAdditionalMessages(): ?AdditionalMessages {
        return $this->additional_messages ?? null;
    }
}
