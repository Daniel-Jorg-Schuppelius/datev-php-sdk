<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CustomFieldID.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Law\CustomFields;

use APIToolkit\Entities\GUID;
use Psr\Log\LoggerInterface;

class CustomFieldID extends GUID {
    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
        $this->entityName = 'id';
    }

    /**
     * Die Spec führt die ID je nach Endpunkt als GUID oder als Zahl.
     */
    public function isValid(): bool {
        return is_int($this->value) || parent::isValid();
    }
}
