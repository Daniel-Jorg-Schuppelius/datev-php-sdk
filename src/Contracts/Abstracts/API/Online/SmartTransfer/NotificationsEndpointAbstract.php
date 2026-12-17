<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : NotificationsEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use APIToolkit\Entities\ID;
use Datev\Entities\Online\SmartTransfer\Notifications\{Notification, Notifications};
use Datev\Entities\Online\SmartTransfer\ODataQuery;

/**
 * Benachrichtigungen des SmartTransfer-Kontos (/Notifications).
 */
abstract class NotificationsEndpointAbstract extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Notifications';

    public function search(?ODataQuery $query = null): ?Notifications {
        return $this->logDebugWithTimer(function () use ($query) {
            $body = $this->fetchList($this->getEndpointUrl(), $query);

            return $body === null ? null : Notifications::fromJson($body, self::$logger);
        }, 'Searching SmartTransfer notifications');
    }

    /**
     * @param string|null $select OData-$select
     */
    public function get(ID|int|null $id = null, ?string $select = null): ?Notification {
        $segment = $this->idSegment($id, 'Notification-ID');

        return $this->logDebugWithTimer(function () use ($segment, $select) {
            $body = $this->apiRequest('GET', self::withQuery("{$this->getEndpointUrl()}/{$segment}", ['$select' => $select]));

            return $body === null ? null : Notification::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer notification ({$segment})");
    }
}
