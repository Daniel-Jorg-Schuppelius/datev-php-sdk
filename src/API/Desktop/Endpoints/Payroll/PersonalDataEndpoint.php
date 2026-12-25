<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PersonalDataEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Data\Personal\{PersonalData, PersonalDatum};
use InvalidArgumentException;

class PersonalDataEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'personal-data';

    /**
     * Persönliche Daten eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?PersonalDatum {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return PersonalDatum::fromJson($response, self::$logger);
        }, "Fetching PersonalData for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?PersonalData {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return PersonalData::fromJson($response, self::$logger);
        }, "Searching PersonalData");
    }

    public function update(ID $employeeId, PersonalDatum $personalDatum): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $personalDatum) {
            return parent::putContents(self::payload($personalDatum), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating PersonalData for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(PersonalData $personalData): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $personalData), 'Updating PersonalData');
    }
}
