<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentStatus.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\TraffiqxInvoice\OutboxDocuments;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Verarbeitungsstand einer versandten Rechnung.
 */
class DocumentStatus extends NamedEntity {
    protected ?string $status;

    protected ?string $error_code;

    protected ?string $error_details;

    protected ?bool $downloaded;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    public function getErrorCode(): ?string {
        return $this->error_code ?? null;
    }

    public function getErrorDetails(): ?string {
        return $this->error_details ?? null;
    }

    public function isDownloaded(): bool {
        return $this->downloaded ?? false;
    }
}
