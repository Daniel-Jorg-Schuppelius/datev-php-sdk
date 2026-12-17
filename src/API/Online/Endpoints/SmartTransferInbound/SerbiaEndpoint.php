<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SerbiaEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferInbound;

use DateTimeInterface;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SerbiaEndpointAbstract;
use Datev\Entities\Online\SmartTransfer\Serbia\{SerbiaActions, SerbiaDocuments};

/**
 * smarttransfer:inbound: empfangene Dokumente im serbischen System SEF annehmen oder ablehnen.
 */
class SerbiaEndpoint extends SerbiaEndpointAbstract {
    /**
     * @param DateTimeInterface|string|null $modified nur Dokumente, die seitdem geändert wurden
     */
    public function getReceived(DateTimeInterface|string|null $modified = null, ?string $matchField = null): ?SerbiaDocuments {
        return $this->fetchDocuments('Received', $modified, $matchField);
    }

    public function approve(SerbiaActions $actions): ?SerbiaActions {
        return $this->postActions('Approve', $actions);
    }

    public function reject(SerbiaActions $actions): ?SerbiaActions {
        return $this->postActions('Reject', $actions);
    }
}
