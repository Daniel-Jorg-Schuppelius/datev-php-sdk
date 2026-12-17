<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : UploadOrder.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\PropertyTaxFiles\Files;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Angenommener Upload-Auftrag; order_id wird die Dokument-ID im DMS.
 */
class UploadOrder extends NamedEntity {
    protected ?string $order_id;

    protected ?string $file_name;

    protected ?int $file_size;

    protected ?string $upload_time;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getOrderId(): ?string {
        return $this->order_id ?? null;
    }

    public function getFileName(): ?string {
        return $this->file_name ?? null;
    }

    public function getFileSize(): ?int {
        return $this->file_size ?? null;
    }

    public function getUploadTime(): ?string {
        return $this->upload_time ?? null;
    }
}
