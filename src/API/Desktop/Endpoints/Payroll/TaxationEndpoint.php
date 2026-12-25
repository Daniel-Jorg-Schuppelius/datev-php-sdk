<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TaxationEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Taxations\{Taxation, Taxations};
use InvalidArgumentException;

class TaxationEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'taxation';

    /**
     * Besteuerung eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?Taxation {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Taxation::fromJson($response, self::$logger);
        }, "Fetching Taxation for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Taxations {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Taxations::fromJson($response, self::$logger);
        }, "Searching Taxations");
    }

    public function update(ID $employeeId, Taxation $taxation): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $taxation) {
            return parent::putContents(self::payload($taxation), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating Taxation for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(Taxations $taxations): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $taxations), 'Updating Taxations');
    }
}
