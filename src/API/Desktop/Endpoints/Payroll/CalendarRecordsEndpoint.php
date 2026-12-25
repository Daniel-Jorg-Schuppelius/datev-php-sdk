<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CalendarRecordsEndpoint.php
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
use Datev\Entities\Payroll\CalendarRecords\{CalendarRecord, CalendarRecords};
use InvalidArgumentException;

class CalendarRecordsEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'calendar-records';

    public function get(?ID $id = null): ?CalendarRecord {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CalendarRecord::fromJson($response, self::$logger);
        }, "Fetching CalendarRecord (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?CalendarRecords {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CalendarRecords::fromJson($response, self::$logger);
        }, "Searching CalendarRecords");
    }

    /**
     * true heißt nur: DATEV hat die Liste angenommen. Ob einzelne oder alle Sätze gescheitert
     * sind, sagt createBatchWithResult().
     */
    public function createBatch(CalendarRecords $records): bool {
        $this->createBatchWithResult($records);

        return true;
    }

    public function createBatchWithResult(CalendarRecords $records): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->createObjects("{$this->resourceUrl()}/batch", $records), "Creating batch CalendarRecords");
    }

    public function create(CalendarRecord $calendarRecord): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->resourceUrl(), $calendarRecord), 'Creating CalendarRecord');
    }

    public function update(ID $id, CalendarRecord $calendarRecord): bool {
        return $this->logDebugWithTimer(function () use ($id, $calendarRecord) {
            return parent::putContents(self::payload($calendarRecord), [], $this->resourceUrl($id), 204) === 'success';
        }, "Updating CalendarRecord (ID: {$id->toString()})");
    }

    public function updateBatch(CalendarRecords $calendarRecords): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $calendarRecords), 'Updating CalendarRecords');
    }

    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(function () use ($id) {
            return parent::deleteContents([], $this->resourceUrl($id)) === 'success';
        }, "Deleting CalendarRecord (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?CalendarRecords {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CalendarRecords::fromJson($response, self::$logger);
        }, "Searching CalendarRecords for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?CalendarRecord {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CalendarRecord::fromJson($response, self::$logger);
        }, "Fetching CalendarRecord (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function createForEmployee(ID $employeeId, CalendarRecord $calendarRecord): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->employeeUrl($employeeId), $calendarRecord), "Creating CalendarRecord for Employee (ID: {$employeeId->toString()})");
    }

    public function updateForEmployee(ID $employeeId, ID $id, CalendarRecord $calendarRecord): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id, $calendarRecord) {
            return parent::putContents(self::payload($calendarRecord), [], $this->employeeUrl($employeeId, $id), 204) === 'success';
        }, "Updating CalendarRecord (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatchForEmployee(ID $employeeId, CalendarRecords $calendarRecords): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->employeeUrl($employeeId), $calendarRecords), "Updating CalendarRecords for Employee (ID: {$employeeId->toString()})");
    }
}
