<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AffectedObject.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\AccountingFileImport\ImportLogs;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Vom Import betroffene Datei mit Verarbeitungsstand.
 */
class AffectedObject extends NamedEntity {
    protected ?string $type;

    protected ?string $id;

    protected ?string $status;

    protected ?ValidationMessages $validation_errors;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    /**
     * Prüfmeldungen der API; getValidationErrors() ist die Prüfung der Entität selbst.
     */
    public function getValidationMessages(): ?ValidationMessages {
        return $this->validation_errors ?? null;
    }
}
