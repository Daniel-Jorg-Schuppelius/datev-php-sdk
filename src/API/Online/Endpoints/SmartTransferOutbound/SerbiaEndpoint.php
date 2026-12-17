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

namespace Datev\API\Online\Endpoints\SmartTransferOutbound;

use DateTimeInterface;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\SerbiaEndpointAbstract;
use Datev\Entities\Online\SmartTransfer\Serbia\{SerbiaActions, SerbiaDocuments};

/**
 * smarttransfer:outbound: gesendete Dokumente im serbischen System SEF.
 */
class SerbiaEndpoint extends SerbiaEndpointAbstract {
    /**
     * @param DateTimeInterface|string|null $modified nur Dokumente, die seitdem geändert wurden
     */
    public function getSent(DateTimeInterface|string|null $modified = null, ?string $matchField = null): ?SerbiaDocuments {
        return $this->fetchDocuments('Sent', $modified, $matchField);
    }

    /**
     * POST /Gov/Serbia/Documents/Sent; die Spec beschreibt die Operation als Ablehnen
     * der genannten Dokumente.
     */
    public function reject(SerbiaActions $actions): ?SerbiaActions {
        return $this->postActions('Sent', $actions);
    }
}
