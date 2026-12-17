<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IncomeTaxMetadataUpload.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MyTaxIncomeTaxDocuments\Documents;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Metadaten eines hochzuladenden Einkommensteuer-Belegs (Teil "document").
 */
class IncomeTaxMetadataUpload extends NamedEntity {
    protected ?string $source;

    protected ?string $note;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getSource(): ?string {
        return $this->source ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }
}
