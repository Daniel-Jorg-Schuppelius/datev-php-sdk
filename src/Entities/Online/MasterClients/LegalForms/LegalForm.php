<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : LegalForm.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\LegalForms;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Rechtsform aus dem Katalog der Mandantenstammdaten.
 */
class LegalForm extends NamedEntity {
    protected ?string $id;

    protected ?string $short_name;

    protected ?string $long_name;

    protected ?string $nation;

    protected ?int $type;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getShortName(): ?string {
        return $this->short_name ?? null;
    }

    public function getLongName(): ?string {
        return $this->long_name ?? null;
    }

    public function getNation(): ?string {
        return $this->nation ?? null;
    }

    public function getType(): ?int {
        return $this->type ?? null;
    }
}
