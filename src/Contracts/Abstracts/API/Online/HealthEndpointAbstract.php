<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HealthEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online;

use APIToolkit\Entities\ID;
use Datev\Entities\Online\Common\Health\Health;

/**
 * Spring-Boot-Actuator-Healthcheck der Health-APIs (GET actuator/health).
 * Ein Ordner je Dienst, weil der Ordnername den Dienst bestimmt.
 */
abstract class HealthEndpointAbstract extends EndpointAbstract {
    protected string $endpoint = 'actuator/health';

    public function get(?ID $id = null): ?Health {
        return $this->logDebugWithTimer(function () {
            $response = parent::getContents();

            if (empty($response)) {
                return null;
            }

            return Health::fromJson($response, self::$logger);
        }, 'Fetching Health');
    }
}
