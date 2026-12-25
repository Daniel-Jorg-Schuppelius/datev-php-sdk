<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IntegerID.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\OrderManagement;

use APIToolkit\Entities\GUID;

/**
 * Ganzzahlige ID in einem Feld, das bisher als GUID typisiert ist. Erbt von GUID, damit
 * Aufrufer mit diesem Typ weiterlaufen; gültig ist, was die Spec nennt: eine Zahl.
 */
class IntegerID extends GUID {
    public function isValid(): bool {
        return is_int($this->value) || (is_string($this->value) && ctype_digit($this->value));
    }
}
