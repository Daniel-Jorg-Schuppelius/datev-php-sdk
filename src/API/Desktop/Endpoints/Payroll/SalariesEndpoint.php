<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SalariesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\Salaries\{Salaries, Salary};
use InvalidArgumentException;

class SalariesEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'salaries';

    public function get(?ID $id = null): ?Salary {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            // Die Spec nennt für GET /salaries/{salary-id} die Listenantwort, die Beschreibung einen Lohn.
            if (str_starts_with(ltrim($response), '[')) {
                $salaries = Salaries::fromJson($response, self::$logger);

                return $salaries->find(static fn (Salary $salary): bool => ($salary->toArray()['id'] ?? null) === $id->toString())
                    ?? $salaries->getFirstValue();
            }

            return Salary::fromJson($response, self::$logger);
        }, "Fetching Salary (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Salaries {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Salaries::fromJson($response, self::$logger);
        }, "Searching Salaries");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?Salaries {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Salaries::fromJson($response, self::$logger);
        }, "Searching Salaries for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?Salary {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Salary::fromJson($response, self::$logger);
        }, "Fetching Salary (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }
}
