<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HourlyWagesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\HourlyWages\{HourlyWage, HourlyWages};
use InvalidArgumentException;

class HourlyWagesEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'hourly-wages';

    /**
     * @deprecated Die DATEV-Spezifikation kennt diesen Pfad nicht; der Einzelabruf geht nur je Mitarbeiter: getForEmployee().
     */
    public function get(?ID $id = null): ?HourlyWage {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return HourlyWage::fromJson($response, self::$logger);
        }, "Fetching HourlyWage (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?HourlyWages {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return HourlyWages::fromJson($response, self::$logger);
        }, "Searching HourlyWages");
    }

    public function updateBatch(HourlyWages $hourlyWages): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $hourlyWages), 'Updating HourlyWages');
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?HourlyWages {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return HourlyWages::fromJson($response, self::$logger);
        }, "Searching HourlyWages for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?HourlyWage {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return HourlyWage::fromJson($response, self::$logger);
        }, "Fetching HourlyWage (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function updateForEmployee(ID $employeeId, ID $id, HourlyWage $hourlyWage): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id, $hourlyWage) {
            return parent::putContents(self::payload($hourlyWage), [], $this->employeeUrl($employeeId, $id), 204) === 'success';
        }, "Updating HourlyWage (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatchForEmployee(ID $employeeId, HourlyWages $hourlyWages): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->employeeUrl($employeeId), $hourlyWages), "Updating HourlyWages for Employee (ID: {$employeeId->toString()})");
    }
}
