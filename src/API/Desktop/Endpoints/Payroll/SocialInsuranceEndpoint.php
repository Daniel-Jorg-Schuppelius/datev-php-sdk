<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SocialInsuranceEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Insurances\Social\{SocialInsurance, SocialInsurances};
use InvalidArgumentException;

class SocialInsuranceEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'social-insurance';

    /**
     * Sozialversicherung eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?SocialInsurance {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return SocialInsurance::fromJson($response, self::$logger);
        }, "Fetching SocialInsurance for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?SocialInsurances {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return SocialInsurances::fromJson($response, self::$logger);
        }, "Searching SocialInsurances");
    }

    public function update(ID $employeeId, SocialInsurance $socialInsurance): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $socialInsurance) {
            return parent::putContents(self::payload($socialInsurance), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating SocialInsurance for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(SocialInsurances $socialInsurances): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $socialInsurances), 'Updating SocialInsurances');
    }
}
