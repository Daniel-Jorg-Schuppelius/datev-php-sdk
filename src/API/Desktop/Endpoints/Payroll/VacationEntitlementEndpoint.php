<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : VacationEntitlementEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\VacationEntitlements\{VacationEntitlement, VacationEntitlements};
use InvalidArgumentException;

class VacationEntitlementEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'vacation-entitlement';

    /**
     * Urlaubsanspruch eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?VacationEntitlement {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VacationEntitlement::fromJson($response, self::$logger);
        }, "Fetching VacationEntitlement for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?VacationEntitlements {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VacationEntitlements::fromJson($response, self::$logger);
        }, "Searching VacationEntitlements");
    }

    public function update(ID $employeeId, VacationEntitlement $vacationEntitlement): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $vacationEntitlement) {
            return parent::putContents(self::payload($vacationEntitlement), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating VacationEntitlement for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(VacationEntitlements $vacationEntitlements): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $vacationEntitlements), 'Updating VacationEntitlements');
    }
}
