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

namespace Datev\API\Online\Endpoints\SmartTransferOutbound;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\DocumentsEndpointAbstract;
use Datev\Entities\Online\SmartTransfer\Documents\Documents;
use Psr\Http\Message\StreamInterface;

/**
 * smarttransfer:outbound: Dokument abrufen, Anhänge und Aktionen. Öffentliche Anhänge
 * (gehen an den Empfänger), Zurückhalten, Senden und das Zurücksetzen von
 * Prüffehlern gibt es nur hier.
 */
class DocumentsEndpoint extends DocumentsEndpointAbstract {
    /**
     * Lädt einen öffentlichen Anhang hoch; die API antwortet mit einer Ganzzahl.
     */
    public function uploadPublicAttachment(ID|int $id, string|StreamInterface $attachment, string $filename): ?int {
        return self::toInt($this->postAttachment($id, 'PublicAttachment', $attachment, $filename));
    }

    public function deletePublicAttachment(ID|int $id): ?Documents {
        $body = $this->deleteAttachment($id, 'PublicAttachment');

        return $body === null ? null : Documents::fromJson($body, self::$logger);
    }

    public function hold(ID|int $id): ?int {
        return $this->documentAction($id, 'Hold');
    }

    public function send(ID|int $id): ?int {
        return $this->documentAction($id, 'Send');
    }

    public function resetValidationError(ID|int $id): ?int {
        return $this->documentAction($id, 'ResetValidationError');
    }
}
