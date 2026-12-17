<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Log.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Logs;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Protokolleintrag des SmartTransfer-Kontos.
 */
class Log extends NamedEntity {
    protected ?int $id;

    protected ?string $module;

    protected ?int $severity;

    protected ?int $reference;

    protected ?int $referenceType;

    protected ?int $userId;

    protected ?string $text;

    protected ?string $action;

    protected ?string $actionParameters;

    protected ?string $subModule;

    protected ?string $created;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }

    public function getModule(): ?string {
        return $this->module ?? null;
    }

    public function getSeverity(): ?int {
        return $this->severity ?? null;
    }

    public function getReference(): ?int {
        return $this->reference ?? null;
    }

    public function getReferenceType(): ?int {
        return $this->referenceType ?? null;
    }

    public function getUserId(): ?int {
        return $this->userId ?? null;
    }

    public function getText(): ?string {
        return $this->text ?? null;
    }

    public function getAction(): ?string {
        return $this->action ?? null;
    }

    public function getActionParameters(): ?string {
        return $this->actionParameters ?? null;
    }

    public function getSubModule(): ?string {
        return $this->subModule ?? null;
    }

    public function getCreated(): ?string {
        return $this->created ?? null;
    }
}
