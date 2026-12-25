<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DataEnvironmentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\DataEnvironments\DataEnvironment;
use InvalidArgumentException;

/**
 * master-data:master-clients v3: Datenbestand mit Organisationen und Betrieben.
 */
class DataEnvironmentsEndpoint extends EndpointAbstract {
    protected string $endpoint = 'data-environments';

    /**
     * @param string|null $expand none (Standard), organizations oder *
     */
    public function get(ID|int|string|null $number = null, ?string $expand = null): ?DataEnvironment {
        $value = match (true) {
            $number === null => '',
            is_int($number) => (string) $number,
            default => self::idToString($number),
        };
        if ($value === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Data environment number is required');
        }

        return $this->logDebugWithTimer(function () use ($value, $expand) {
            $urlPath = self::withQuery("{$this->getEndpointUrl()}/" . self::pathSegment($value), ['expand' => $expand]);
            $response = parent::getContents([], [], $urlPath);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return DataEnvironment::fromJson($response, self::$logger);
        }, "Fetching DataEnvironment ({$value})");
    }
}
