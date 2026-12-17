<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : LegalFormsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\LegalForms\LegalForms;

/**
 * master-data:master-clients v3: Katalog der Rechtsformen.
 */
class LegalFormsEndpoint extends EndpointAbstract {
    protected string $endpoint = 'legal-forms';

    public function search(): ?LegalForms {
        return $this->logDebugWithTimer(function () {
            $response = parent::getContents();

            if (empty($response) || $response === '[]') {
                return null;
            }

            return LegalForms::fromJson($response, self::$logger);
        }, 'Fetching LegalForms');
    }
}
