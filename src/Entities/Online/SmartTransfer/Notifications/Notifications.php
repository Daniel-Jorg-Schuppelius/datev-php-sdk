<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Notifications.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Notifications;

use Datev\Entities\Online\SmartTransfer\ODataCollection;
use Psr\Log\LoggerInterface;

/**
 * @extends ODataCollection<Notification>
 */
class Notifications extends ODataCollection {
    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        $this->valueClassName = Notification::class;
        parent::__construct($data, $logger);
    }
}
