<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AppsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\Apps\AppUpdate;

/**
 * master-data:master-clients v3: Bausteine (Bricks) der aufrufenden App.
 */
class AppsEndpoint extends EndpointAbstract {
    protected string $endpoint = 'apps';

    public function update(AppUpdate $app): void {
        $this->logDebugWithTimer(function () use ($app): void {
            parent::putContents(self::payload($app), [], $this->getEndpointUrl(), 200);
        }, 'Updating App bricks');
    }
}
