<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OutboxDocumentId.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\TraffiqxInvoice\OutboxDocuments;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Versandte Rechnung im Postausgang.
 */
class OutboxDocumentId extends NamedEntity {
    protected ?string $document_id;

    protected ?string $status;

    protected ?bool $downloaded;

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

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    public function isDownloaded(): bool {
        return $this->downloaded ?? false;
    }

    public function getHref(): ?string {
        return $this->href ?? null;
    }
}
