<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PrivateInsuranceEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Insurances\Private\{PrivateInsurance, PrivateInsurances};
use InvalidArgumentException;

class PrivateInsuranceEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'private-insurance';

    /**
     * Private Kranken- und Pflegeversicherung eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?PrivateInsurance {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return PrivateInsurance::fromJson($response, self::$logger);
        }, "Fetching PrivateInsurance for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?PrivateInsurances {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return PrivateInsurances::fromJson($response, self::$logger);
        }, "Searching PrivateInsurances");
    }

    public function update(ID $employeeId, PrivateInsurance $privateInsurance): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $privateInsurance) {
            return parent::putContents(self::payload($privateInsurance), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating PrivateInsurance for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(PrivateInsurances $privateInsurances): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $privateInsurances), 'Updating PrivateInsurances');
    }
}
