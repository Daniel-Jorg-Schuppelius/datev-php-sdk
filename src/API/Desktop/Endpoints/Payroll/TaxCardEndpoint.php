<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TaxCardEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Taxations\TaxCards\{TaxCard, TaxCards};
use InvalidArgumentException;

class TaxCardEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'tax-card';

    /**
     * Lohnsteuerabzugsmerkmale eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?TaxCard {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TaxCard::fromJson($response, self::$logger);
        }, "Fetching TaxCard for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?TaxCards {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TaxCards::fromJson($response, self::$logger);
        }, "Searching TaxCards");
    }

    public function update(ID $employeeId, TaxCard $taxCard): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $taxCard) {
            return parent::putContents(self::payload($taxCard), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating TaxCard for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(TaxCards $taxCards): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $taxCards), 'Updating TaxCards');
    }
}
