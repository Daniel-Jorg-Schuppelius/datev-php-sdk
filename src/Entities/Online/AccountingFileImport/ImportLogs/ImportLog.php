<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ImportLog.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\AccountingFileImport\ImportLogs;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Protokoll eines Dateiimports (Rechnungen im UN/CEFACT-Format).
 */
class ImportLog extends NamedEntity {
    protected ?string $id;

    protected ?string $correlation_id;

    protected ?string $timestamp;

    protected ?ImportLogSource $source;

    protected ?AffectedObjects $affected_objects;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getCorrelationId(): ?string {
        return $this->correlation_id ?? null;
    }

    public function getTimestamp(): ?string {
        return $this->timestamp ?? null;
    }

    public function getSource(): ?ImportLogSource {
        return $this->source ?? null;
    }

    public function getAffectedObjects(): ?AffectedObjects {
        return $this->affected_objects ?? null;
    }
}
