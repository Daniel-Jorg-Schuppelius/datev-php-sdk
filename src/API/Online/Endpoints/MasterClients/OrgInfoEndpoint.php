<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OrgInfoEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\OrgInfos\OrgInfos;

/**
 * master-data:master-clients v3: Geschäftspartner und Datenbestände des angemeldeten Nutzers.
 */
class OrgInfoEndpoint extends EndpointAbstract {
    protected string $endpoint = 'org-info';

    public function search(): ?OrgInfos {
        return $this->logDebugWithTimer(function () {
            $response = parent::getContents();

            if (empty($response) || $response === '[]') {
                return null;
            }

            return OrgInfos::fromJson($response, self::$logger);
        }, 'Fetching OrgInfo');
    }
}
