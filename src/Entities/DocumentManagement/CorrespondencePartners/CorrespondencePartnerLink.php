<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CorrespondencePartnerLink.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\CorrespondencePartners;

use APIToolkit\Entities\Information\Link;
use Psr\Log\LoggerInterface;

class CorrespondencePartnerLink extends Link {
    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
        $this->entityName = 'correspondence_partner_link';
        // Den Verweis liefert DATEV; er bleibt, wie er kam, statt vom Toolkit normalisiert zu werden.
        if (is_string($data)) {
            $this->value = $data;
        }
    }
}
