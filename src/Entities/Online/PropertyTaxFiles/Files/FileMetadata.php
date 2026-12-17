<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : FileMetadata.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\PropertyTaxFiles\Files;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Metadaten einer Datei zur Grundsteuererklärung (Teil "metadata").
 */
class FileMetadata extends NamedEntity {
    protected ?string $description;

    protected ?string $file_creation_time;

    protected ?string $keywords;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }

    public function getFileCreationTime(): ?string {
        return $this->file_creation_time ?? null;
    }

    public function getKeywords(): ?string {
        return $this->keywords ?? null;
    }
}
