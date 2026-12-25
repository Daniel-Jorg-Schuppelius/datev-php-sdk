<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostCentersEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\CostCenters\{CostCenter, CostCenters};
use InvalidArgumentException;

class CostCentersEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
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

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/cost-systems/{$this->pathSegment($this->costSystemId->toString())}/cost-centers";
    }

    public function get(?ID $id = null): ?CostCenter {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $costCenterId = null): ?CostCenter {
        if (is_null($costCenterId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Cost Center ID is required');
        }

        return $this->logDebugWithTimer(function () use ($costCenterId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($costCenterId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostCenter::fromJson($response, self::$logger);
        }, "Fetching CostCenter (ID: {$costCenterId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?CostCenters {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostCenters::fromJson($response, self::$logger);
        }, 'Searching CostCenters');
    }

    public function update(ID $id, CostCenter $costCenter): bool {
        return $this->logDebugWithTimer(fn () => $this->updateObject("{$this->getBaseUrl()}/{$this->pathSegment($id->toString())}", $costCenter, $id), "Updating CostCenter (ID: {$id->toString()})");
    }
}
