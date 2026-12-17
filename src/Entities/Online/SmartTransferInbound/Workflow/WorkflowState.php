<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : WorkflowState.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransferInbound\Workflow;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Stand des Eingangs-Workflows eines Dokuments.
 */
class WorkflowState extends NamedEntity {
    protected ?string $workflow;

    protected ?string $state;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getWorkflow(): ?string {
        return $this->workflow ?? null;
    }

    public function getState(): ?string {
        return $this->state ?? null;
    }
}
