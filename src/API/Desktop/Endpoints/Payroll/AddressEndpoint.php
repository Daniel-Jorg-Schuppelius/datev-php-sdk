<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AddressEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\Addresses\{Address, Addresses};
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use InvalidArgumentException;

class AddressEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'address';

    /**
     * Anschrift eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?Address {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Address::fromJson($response, self::$logger);
        }, "Fetching Address for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Addresses {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Addresses::fromJson($response, self::$logger);
        }, "Searching Addresses");
    }

    public function update(ID $employeeId, Address $address): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $address) {
            return parent::putContents(self::payload($address), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating Address for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(Addresses $addresses): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $addresses), 'Updating Addresses');
    }
}
