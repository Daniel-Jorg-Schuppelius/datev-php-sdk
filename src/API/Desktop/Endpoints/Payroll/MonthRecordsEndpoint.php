<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MonthRecordsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\BatchResponse\Succeeded\CreatedID;
use Datev\Entities\Payroll\MonthlyRecords\{MonthlyRecord, MonthlyRecords};
use InvalidArgumentException;

class MonthRecordsEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'month-records';

    public function get(?ID $id = null): ?MonthlyRecord {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyRecord::fromJson($response, self::$logger);
        }, "Fetching MonthlyRecord (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?MonthlyRecords {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyRecords::fromJson($response, self::$logger);
        }, "Searching MonthlyRecords");
    }

    /**
     * true heißt nur: DATEV hat die Liste angenommen. Ob einzelne oder alle Sätze gescheitert
     * sind, sagt createBatchWithResult().
     */
    public function createBatch(MonthlyRecords $records): bool {
        $this->createBatchWithResult($records);

        return true;
    }

    public function createBatchWithResult(MonthlyRecords $records): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->createObjects("{$this->resourceUrl()}/batch", $records), "Creating batch MonthlyRecords");
    }

    public function create(MonthlyRecord $monthlyRecord): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->resourceUrl(), $monthlyRecord), 'Creating MonthlyRecord');
    }

    public function update(ID $id, MonthlyRecord $monthlyRecord): bool {
        return $this->logDebugWithTimer(function () use ($id, $monthlyRecord) {
            return parent::putContents(self::payload($monthlyRecord), [], $this->resourceUrl($id), 204) === 'success';
        }, "Updating MonthlyRecord (ID: {$id->toString()})");
    }

    public function updateBatch(MonthlyRecords $monthlyRecords): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $monthlyRecords), 'Updating MonthlyRecords');
    }

    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(function () use ($id) {
            return parent::deleteContents([], $this->resourceUrl($id)) === 'success';
        }, "Deleting MonthlyRecord (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?MonthlyRecords {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyRecords::fromJson($response, self::$logger);
        }, "Searching MonthlyRecords for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?MonthlyRecord {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyRecord::fromJson($response, self::$logger);
        }, "Fetching MonthlyRecord (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function createForEmployee(ID $employeeId, MonthlyRecord $monthlyRecord): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->employeeUrl($employeeId), $monthlyRecord), "Creating MonthlyRecord for Employee (ID: {$employeeId->toString()})");
    }

    public function updateForEmployee(ID $employeeId, ID $id, MonthlyRecord $monthlyRecord): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id, $monthlyRecord) {
            return parent::putContents(self::payload($monthlyRecord), [], $this->employeeUrl($employeeId, $id), 204) === 'success';
        }, "Updating MonthlyRecord (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatchForEmployee(ID $employeeId, MonthlyRecords $monthlyRecords): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->employeeUrl($employeeId), $monthlyRecords), "Updating MonthlyRecords for Employee (ID: {$employeeId->toString()})");
    }
}
