<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferInbound;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\DocumentsEndpointAbstract;

/**
 * smarttransfer:inbound: Dokument abrufen, Anhänge und Aktionen. Die Eingangsaktionen
 * (Erfassung, automatische Buchung, Fehler im Posteingang) gibt es nur hier.
 */
class DocumentsEndpoint extends DocumentsEndpointAbstract {
    public function unlockCapturing(ID|int $id): ?int {
        return $this->documentAction($id, 'UnlockCapturing');
    }

    public function disableAutomatedAccounting(ID|int $id): ?int {
        return $this->documentAction($id, 'DisableAutomatedAccounting');
    }

    public function deleteInbound(ID|int $id): ?int {
        return $this->documentAction($id, 'DeleteInbound');
    }

    public function reprocessInbound(ID|int $id): ?int {
        return $this->documentAction($id, 'ReprocessInbound');
    }

    public function releaseInbound(ID|int $id): ?int {
        return $this->documentAction($id, 'ReleaseInbound');
    }

    public function resetErrorInbox(ID|int $id): ?int {
        return $this->documentAction($id, 'ResetErrorInbox');
    }
}
