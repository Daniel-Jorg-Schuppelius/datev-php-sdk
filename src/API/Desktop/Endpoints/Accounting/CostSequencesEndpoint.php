<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostSequencesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\CostSequences\{CostSequence, CostSequences};
use InvalidArgumentException;

class CostSequencesEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

    protected ID $clientId;
    protected ID $fiscalYearId;
    protected ID $costSystemId;

    public function setClientId(ID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setFiscalYearId(ID $fiscalYearId): void {
        $this->fiscalYearId = $fiscalYearId;
    }

    public function setCostSystemId(ID $costSystemId): void {
        $this->costSystemId = $costSystemId;
    }

    protected function getBaseUrl(): string {
        if (!isset($this->clientId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        if (!isset($this->fiscalYearId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Fiscal Year ID is required');
        }

        if (!isset($this->costSystemId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Cost System ID is required');
        }

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/cost-systems/{$this->pathSegment($this->costSystemId->toString())}/cost-sequences";
    }

    public function get(?ID $id = null): ?CostSequence {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $costSequenceId = null): ?CostSequence {
        if (is_null($costSequenceId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Cost Sequence ID is required');
        }

        return $this->logDebugWithTimer(function () use ($costSequenceId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($costSequenceId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostSequence::fromJson($response, self::$logger);
        }, "Fetching CostSequence (ID: {$costSequenceId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?CostSequences {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostSequences::fromJson($response, self::$logger);
        }, 'Searching CostSequences');
    }

    public function update(ID $id, CostSequence $costSequence): bool {
        return $this->logDebugWithTimer(fn () => $this->updateObject("{$this->getBaseUrl()}/{$this->pathSegment($id->toString())}", $costSequence, $id, ['idempotent' => false, 'retry_non_idempotent' => false]), "Updating CostSequence (ID: {$id->toString()})");
    }
}
