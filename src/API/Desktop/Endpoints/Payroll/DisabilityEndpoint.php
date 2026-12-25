<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DisabilityEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Disabilities\{Disabilities, Disability};
use InvalidArgumentException;

class DisabilityEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'disability';

    /**
     * Schwerbehinderung eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?Disability {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Disability::fromJson($response, self::$logger);
        }, "Fetching Disability for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Disabilities {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Disabilities::fromJson($response, self::$logger);
        }, "Searching Disabilities");
    }

    public function update(ID $employeeId, Disability $disability): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $disability) {
            return parent::putContents(self::payload($disability), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating Disability for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(Disabilities $disabilities): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $disabilities), 'Updating Disabilities');
    }
}
