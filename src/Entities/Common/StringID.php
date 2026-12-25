<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : StringID.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Common;

use APIToolkit\Entities\ID;

/**
 * ID, die die Spec als Text führt: GUID, Kürzel ("S00051", "NA") oder zusammengesetzte
 * Schlüssel ("1_-672289624"). APIToolkit\Entities\ID lässt nur Zahlen gelten.
 */
class StringID extends ID {
    public function isValid(): bool {
        return is_string($this->value) ? trim($this->value) !== '' : parent::isValid();
    }
}
