<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Documents.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Documents;

use Datev\Entities\Online\SmartTransfer\ODataCollection;
use Psr\Log\LoggerInterface;

/**
 * @extends ODataCollection<Document>
 */
class Documents extends ODataCollection {
    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        $this->valueClassName = Document::class;
        parent::__construct($data, $logger);
    }
}
