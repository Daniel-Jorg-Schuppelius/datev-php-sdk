<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : WorkflowEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferInbound;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SmartTransferEndpointAbstract;
use Datev\Entities\Online\SmartTransferInbound\Workflow\{Table, TableDefinitions, WorkflowState, WorkflowTransition, WorkflowTransitions};

/**
 * smarttransfer:inbound: Eingangs-Workflow eines Dokuments und seine Tabellen.
 */
class WorkflowEndpoint extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Workflow';

    public function getState(ID|int $documentId): ?WorkflowState {
        $segment = $this->idSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/Inbound/{$segment}/State");

            return $body === null ? null : WorkflowState::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer workflow state ({$segment})");
    }

    public function getTransitions(ID|int $documentId): ?WorkflowTransitions {
        $segment = $this->idSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/Inbound/{$segment}/State/Transitions");

            return $body === null ? null : WorkflowTransitions::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer workflow transitions ({$segment})");
    }

    /**
     * Führt einen Übergang aus (einen aus getTransitions()). Ein zweiter Versuch
     * könnte einen weiteren Übergang auslösen, deshalb keine Wiederholung.
     */
    public function transition(ID|int $documentId, WorkflowTransition $transition): ?WorkflowState {
        $segment = $this->idSegment($documentId);

        return $this->logDebugWithTimer(function () use ($segment, $transition) {
            $body = $this->apiRequest('POST', "{$this->getEndpointUrl()}/{$segment}/Inbound/State/Transition", ['json' => self::payload($transition), 'retry_non_idempotent' => false]);

            return $body === null ? null : WorkflowState::fromJson($body, self::$logger);
        }, "Applying SmartTransfer workflow transition ({$segment})");
    }

    public function getTables(string $workflowName): ?TableDefinitions {
        $workflow = $this->idSegment($workflowName, 'Workflow name');

        return $this->logDebugWithTimer(function () use ($workflow) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/{$workflow}/Tables");

            return $body === null ? null : TableDefinitions::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer workflow tables ({$workflow})");
    }

    public function getTableContents(ID|int $documentId, string $tableName): ?Table {
        $segment = $this->idSegment($documentId);
        $table = $this->idSegment($tableName, 'Table name');

        return $this->logDebugWithTimer(function () use ($segment, $table) {
            $body = $this->apiRequest('GET', "{$this->getEndpointUrl()}/{$segment}/Tables/{$table}/Contents");

            return $body === null ? null : Table::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer workflow table ({$segment}/{$table})");
    }
}
