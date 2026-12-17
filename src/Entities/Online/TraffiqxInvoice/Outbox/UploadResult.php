<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : UploadResult.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\TraffiqxInvoice\Outbox;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Ergebnis eines Rechnungsversands über TRAFFIQX.
 */
class UploadResult extends NamedEntity {
    protected ?string $document_id;

    protected ?string $href;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getDocumentId(): ?string {
        return $this->document_id ?? null;
    }

    public function getHref(): ?string {
        return $this->href ?? null;
    }
}
