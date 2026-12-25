<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : VoluntaryInsuranceEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Insurances\Voluntary\{VoluntaryInsurance, VoluntaryInsurances};
use InvalidArgumentException;

class VoluntaryInsuranceEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'voluntary-insurance';

    /**
     * Freiwillige Kranken- und Pflegeversicherung eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?VoluntaryInsurance {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VoluntaryInsurance::fromJson($response, self::$logger);
        }, "Fetching VoluntaryInsurance for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?VoluntaryInsurances {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VoluntaryInsurances::fromJson($response, self::$logger);
        }, "Searching VoluntaryInsurances");
    }

    public function update(ID $employeeId, VoluntaryInsurance $voluntaryInsurance): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $voluntaryInsurance) {
            return parent::putContents(self::payload($voluntaryInsurance), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating VoluntaryInsurance for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(VoluntaryInsurances $voluntaryInsurances): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $voluntaryInsurances), 'Updating VoluntaryInsurances');
    }
}
