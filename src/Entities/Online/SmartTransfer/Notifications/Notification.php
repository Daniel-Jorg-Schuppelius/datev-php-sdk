<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Notification.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Notifications;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Benachrichtigung zu einem Dokument. state ist eine Zahl (0–5, 9); die Spec
 * nennt keine Bedeutungen, deshalb kein Enum.
 */
class Notification extends NamedEntity {
    protected ?int $id;

    protected ?int $clientId;

    protected ?int $state;

    protected ?string $language;

    protected ?string $receiverEmail;

    protected ?string $returnAddress;

    protected ?string $senderEmail;

    protected ?string $country;

    protected ?string $type;

    protected ?int $documentId;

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

    public function getClientId(): ?int {
        return $this->clientId ?? null;
    }

    public function getState(): ?int {
        return $this->state ?? null;
    }

    public function getLanguage(): ?string {
        return $this->language ?? null;
    }

    public function getReceiverEmail(): ?string {
        return $this->receiverEmail ?? null;
    }

    public function getReturnAddress(): ?string {
        return $this->returnAddress ?? null;
    }

    public function getSenderEmail(): ?string {
        return $this->senderEmail ?? null;
    }

    public function getCountry(): ?string {
        return $this->country ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getDocumentId(): ?int {
        return $this->documentId ?? null;
    }

    public function getCreated(): ?string {
        return $this->created ?? null;
    }
}
