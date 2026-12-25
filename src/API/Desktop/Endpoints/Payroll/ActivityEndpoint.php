<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ActivityEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\Activities\{Activities, Activity};
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use InvalidArgumentException;

class ActivityEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'activity';

    /**
     * Tätigkeit eines Mitarbeiters des gesetzten Mandanten.
     */
    public function get(?ID $employeeId = null): ?Activity {
        if (is_null($employeeId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($employeeId) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Activity::fromJson($response, self::$logger);
        }, "Fetching Activity for Employee (ID: {$employeeId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Activities {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Activities::fromJson($response, self::$logger);
        }, "Searching Activities");
    }

    public function update(ID $employeeId, Activity $activity): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $activity) {
            return parent::putContents(self::payload($activity), [], $this->employeeUrl($employeeId), 204) === 'success';
        }, "Updating Activity for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatch(Activities $activities): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $activities), 'Updating Activities');
    }
}
