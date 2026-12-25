<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostAccountingRecordsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\CostAccountingRecords\{CostAccountingRecord, CostAccountingRecords};
use InvalidArgumentException;

class CostAccountingRecordsEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

    protected ID $clientId;
    protected ID $fiscalYearId;
    protected ID $costSystemId;
    protected ID $costSequenceId;

    public function setClientId(ID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setFiscalYearId(ID $fiscalYearId): void {
        $this->fiscalYearId = $fiscalYearId;
    }

    public function setCostSystemId(ID $costSystemId): void {
        $this->costSystemId = $costSystemId;
    }

    public function setCostSequenceId(ID $costSequenceId): void {
        $this->costSequenceId = $costSequenceId;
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

        if (!isset($this->costSequenceId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Cost Sequence ID is required');
        }

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/cost-systems/{$this->pathSegment($this->costSystemId->toString())}/cost-sequences/{$this->pathSegment($this->costSequenceId->toString())}/cost-accounting-records";
    }

    /**
     * @deprecated Die DATEV-Spezifikation Accounting 1.7.4.4 kennt nur Liste und Anlage; search() verwenden.
     */
    public function get(?ID $id = null): ?CostAccountingRecord {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    /**
     * @deprecated Die DATEV-Spezifikation Accounting 1.7.4.4 kennt nur Liste und Anlage; search() verwenden.
     */
    public function getById(?string $recordId = null): ?CostAccountingRecord {
        if (is_null($recordId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Cost Accounting Record ID is required');
        }

        return $this->logDebugWithTimer(function () use ($recordId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($recordId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostAccountingRecord::fromJson($response, self::$logger);
        }, "Fetching CostAccountingRecord (ID: {$recordId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?CostAccountingRecords {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostAccountingRecords::fromJson($response, self::$logger);
        }, 'Searching CostAccountingRecords');
    }

    /**
     * Die Antwort nennt keine ID: Die Spec schickt weder Body noch Link-Header zurück.
     * Nie wiederholt, sonst stünde der Satz doppelt in der Kostenfolge.
     */
    public function create(CostAccountingRecord $record): bool {
        return $this->logDebugWithTimer(function () use ($record) {
            parent::postContents(self::payload($record), ['retry_non_idempotent' => false], $this->getBaseUrl(), [200, 204]);

            return true;
        }, 'Creating CostAccountingRecord');
    }
}
