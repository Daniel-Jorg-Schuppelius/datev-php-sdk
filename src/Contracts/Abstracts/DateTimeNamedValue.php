<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DateTimeNamedValue.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts;

use APIToolkit\Contracts\Abstracts\NamedValue;
use Datev\Contracts\Interfaces\PayloadInterface;
use Datev\Contracts\Traits\HasValidFrom;
use Psr\Log\LoggerInterface;

abstract class DateTimeNamedValue extends NamedValue implements PayloadInterface {
    use HasValidFrom;

    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($this->takeValidFrom($data), $logger);
    }
}
