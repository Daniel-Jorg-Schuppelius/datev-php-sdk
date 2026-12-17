<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ValidationMessage.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\AccountingFileImport\ImportLogs;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Prüfmeldung zu einer importierten Datei.
 */
class ValidationMessage extends NamedEntity {
    protected ?string $id;

    protected ?string $description;

    protected ?string $severity;

    protected ?string $help_uri;

    protected ?string $path;

    /** @var list<string>|null */
    protected ?array $affected_fields;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }

    public function getSeverity(): ?string {
        return $this->severity ?? null;
    }

    public function getHelpUri(): ?string {
        return $this->help_uri ?? null;
    }

    public function getPath(): ?string {
        return $this->path ?? null;
    }

    /**
     * @return list<string>
     */
    public function getAffectedFields(): array {
        return $this->affected_fields ?? [];
    }
}
