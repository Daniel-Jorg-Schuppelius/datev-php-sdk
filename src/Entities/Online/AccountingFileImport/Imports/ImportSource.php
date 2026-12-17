<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ImportSource.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\AccountingFileImport\Imports;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Pflichtangaben zum einliefernden System; die Felder gehen als einzelne
 * Formularteile neben der Datei in den Multipart-Upload.
 */
class ImportSource extends NamedEntity {
    protected ?string $source_client_id;

    protected ?string $source_client_name;

    protected ?string $source_client_uri;

    protected ?string $source_user_email;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getSourceClientId(): ?string {
        return $this->source_client_id ?? null;
    }

    public function getSourceClientName(): ?string {
        return $this->source_client_name ?? null;
    }

    public function getSourceClientUri(): ?string {
        return $this->source_client_uri ?? null;
    }

    public function getSourceUserEmail(): ?string {
        return $this->source_user_email ?? null;
    }
}
