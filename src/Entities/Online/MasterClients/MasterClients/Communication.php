<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Communication.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Kommunikationsverbindung (Telefon, E-Mail, Internet, Fax).
 */
class Communication extends NamedEntity {
    protected ?string $id;

    protected ?string $type;

    protected ?string $data_content;

    protected ?string $number_standardized;

    protected ?string $note;

    protected ?bool $is_main_communication;

    protected ?bool $is_management_phone;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getDataContent(): ?string {
        return $this->data_content ?? null;
    }

    public function getNumberStandardized(): ?string {
        return $this->number_standardized ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function isMainCommunication(): bool {
        return $this->is_main_communication ?? false;
    }

    public function isManagementPhone(): bool {
        return $this->is_management_phone ?? false;
    }
}
