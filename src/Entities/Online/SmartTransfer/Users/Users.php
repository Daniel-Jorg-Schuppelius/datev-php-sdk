<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Users.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Users;

use Datev\Entities\Online\SmartTransfer\ODataCollection;
use Psr\Log\LoggerInterface;

/**
 * @extends ODataCollection<User>
 */
class Users extends ODataCollection {
    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        $this->valueClassName = User::class;
        parent::__construct($data, $logger);
    }
}
