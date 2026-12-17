<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MasterClient.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Mandant der Mandantenstammdaten (MasterClientFull).
 */
class MasterClient extends NamedEntity {
    protected ?string $id;

    protected ?int $data_environment_number;

    protected ?string $revision;

    protected ?string $etag;

    protected ?Container $container;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getDataEnvironmentNumber(): ?int {
        return $this->data_environment_number ?? null;
    }

    public function getRevision(): ?string {
        return $this->revision ?? null;
    }

    public function getEtag(): ?string {
        return $this->etag ?? null;
    }

    public function getContainer(): ?Container {
        return $this->container ?? null;
    }
}
