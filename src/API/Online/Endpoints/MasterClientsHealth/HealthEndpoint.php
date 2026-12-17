<?php
/*
 * Created on   : Fri Jul 03 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HealthEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClientsHealth;

use Datev\Contracts\Abstracts\API\Online\HealthEndpointAbstract;

/**
 * master-data:master-clients-health v3: Spring-Boot-Actuator-Healthcheck (Pfad ohne actuator/).
 */
class HealthEndpoint extends HealthEndpointAbstract {
    protected string $endpoint = 'health';
}
