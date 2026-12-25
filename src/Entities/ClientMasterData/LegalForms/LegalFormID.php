<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : LegalFormID.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\ClientMasterData\LegalForms;

use APIToolkit\Entities\ID;
use DateTime;
use Datev\Contracts\Interfaces\PayloadInterface;
use Datev\Contracts\Traits\HasValidFrom;
use Psr\Log\LoggerInterface;

class LegalFormID extends ID implements PayloadInterface {
    use HasValidFrom;

    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($this->takeValidFrom($data), $logger);
        $this->entityName = 'id';
    }

    public function isValid(): bool {
        return !is_null($this->value) && ($this->valid_from === null || $this->valid_from <= new DateTime);
    }
}
