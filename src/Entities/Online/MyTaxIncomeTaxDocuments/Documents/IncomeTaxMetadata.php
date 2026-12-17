<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IncomeTaxMetadata.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MyTaxIncomeTaxDocuments\Documents;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Metadaten eines hochgeladenen Einkommensteuer-Belegs.
 */
class IncomeTaxMetadata extends NamedEntity {
    protected ?string $document_id;

    protected ?string $client_id;

    protected ?string $source;

    protected ?int $tax_year;

    protected ?string $folder_id;

    protected ?string $note;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getDocumentId(): ?string {
        return $this->document_id ?? null;
    }

    public function getClientId(): ?string {
        return $this->client_id ?? null;
    }

    public function getSource(): ?string {
        return $this->source ?? null;
    }

    public function getTaxYear(): ?int {
        return $this->tax_year ?? null;
    }

    public function getFolderId(): ?string {
        return $this->folder_id ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }
}
