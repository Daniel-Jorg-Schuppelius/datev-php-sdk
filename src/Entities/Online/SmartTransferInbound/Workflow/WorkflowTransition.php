<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : WorkflowTransition.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransferInbound\Workflow;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Möglicher bzw. auszuführender Übergang im Eingangs-Workflow.
 */
class WorkflowTransition extends NamedEntity {
    protected ?int $documentId;

    protected ?string $workflow;

    protected ?string $transition;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getDocumentId(): ?int {
        return $this->documentId ?? null;
    }

    public function getWorkflow(): ?string {
        return $this->workflow ?? null;
    }

    public function getTransition(): ?string {
        return $this->transition ?? null;
    }
}
