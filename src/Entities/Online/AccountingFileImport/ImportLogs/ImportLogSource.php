<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ImportLogSource.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\AccountingFileImport\ImportLogs;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Herkunft der importierten Datei.
 */
class ImportLogSource extends NamedEntity {
    protected ?ImportLogSourceUser $user;

    protected ?ImportLogSourceApplication $application;

    protected ?ImportLogSourceClient $client;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getUser(): ?ImportLogSourceUser {
        return $this->user ?? null;
    }

    public function getApplication(): ?ImportLogSourceApplication {
        return $this->application ?? null;
    }

    public function getClient(): ?ImportLogSourceClient {
        return $this->client ?? null;
    }
}
