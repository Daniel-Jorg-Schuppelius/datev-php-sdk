<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CountryCodesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MasterClients;

use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\MasterClients\CountryCodes\CountryCodes;

/**
 * master-data:master-clients v3: Katalog der Länderkennzeichen.
 */
class CountryCodesEndpoint extends EndpointAbstract {
    protected string $endpoint = 'country-codes';

    public function search(): ?CountryCodes {
        return $this->logDebugWithTimer(function () {
            $response = parent::getContents();

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CountryCodes::fromJson($response, self::$logger);
        }, 'Fetching CountryCodes');
    }
}
