<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmploymentPeriodsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\Succeeded\CreatedID;
use Datev\Entities\Payroll\EmploymentPeriods\{EmploymentPeriod, EmploymentPeriods};

class EmploymentPeriodsEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'employment-periods';

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?EmploymentPeriods {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return EmploymentPeriods::fromJson($response, self::$logger);
        }, "Searching EmploymentPeriods");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?EmploymentPeriods {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return EmploymentPeriods::fromJson($response, self::$logger);
        }, "Searching EmploymentPeriods for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?EmploymentPeriod {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return EmploymentPeriod::fromJson($response, self::$logger);
        }, "Fetching EmploymentPeriod (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function createForEmployee(ID $employeeId, EmploymentPeriod $employmentPeriod): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->employeeUrl($employeeId), $employmentPeriod), "Creating EmploymentPeriod for Employee (ID: {$employeeId->toString()})");
    }

    public function updateForEmployee(ID $employeeId, ID $id, EmploymentPeriod $employmentPeriod): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id, $employmentPeriod) {
            return parent::putContents(self::payload($employmentPeriod), [], $this->employeeUrl($employeeId, $id), 204) === 'success';
        }, "Updating EmploymentPeriod (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function deleteForEmployee(ID $employeeId, ID $id): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            return parent::deleteContents([], $this->employeeUrl($employeeId, $id)) === 'success';
        }, "Deleting EmploymentPeriod (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }
}
