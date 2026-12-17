<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : UsersEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use APIToolkit\Entities\ID;
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use Datev\Entities\Online\SmartTransfer\Users\{User, Users};

/**
 * Benutzer des SmartTransfer-Kontos (/Users). Liste und Einzelabruf verlangen die
 * Administratorrolle, getCurrent() nicht.
 */
abstract class UsersEndpointAbstract extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Users';

    public function search(?ODataQuery $query = null): ?Users {
        return $this->logDebugWithTimer(function () use ($query) {
            $body = $this->fetchList($this->getEndpointUrl(), $query);

            return $body === null ? null : Users::fromJson($body, self::$logger);
        }, 'Searching SmartTransfer users');
    }

    /**
     * @param string|null $select OData-$select
     */
    public function get(ID|int|null $id = null, ?string $select = null): ?User {
        $segment = $this->idSegment($id, 'User-ID');

        return $this->fetchUser($segment, $select);
    }

    /**
     * Der Benutzer, dem der API-Schlüssel gehört.
     *
     * @param string|null $select OData-$select
     */
    public function getCurrent(?string $select = null): ?User {
        return $this->fetchUser('Current', $select);
    }

    private function fetchUser(string $segment, ?string $select): ?User {
        return $this->logDebugWithTimer(function () use ($segment, $select) {
            $body = $this->apiRequest('GET', self::withQuery("{$this->getEndpointUrl()}/{$segment}", ['$select' => $select]));

            return $body === null ? null : User::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer user ({$segment})");
    }
}
