<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Document.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Documents;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Datev\Enums\Online\{SmartTransferDocumentStatus, SmartTransferDocumentType};
use Psr\Log\LoggerInterface;

/**
 * Dokument im Posteingang, Postausgang oder Gesendet-Ordner. InboxDocumentModel,
 * OutboxDocumentModel und SentboxDocumentModel haben dieselben Felder.
 */
class Document extends NamedEntity {
    protected ?int $id;

    protected ?SmartTransferDocumentType $type;

    protected ?int $subType;

    protected ?SmartTransferDocumentStatus $status;

    protected ?float $amount;

    protected ?string $reference;

    protected ?string $customerNumber;

    protected ?string $docDate;

    protected ?string $matchField;

    protected ?string $customField;

    protected ?string $created;

    protected ?string $readyForApi;

    protected ?Party $sender;

    protected ?Party $receiver;

    protected ?string $privateCustomField1;

    protected ?string $privateCustomField2;

    protected ?string $workflowState;

    protected ?int $attachmentCount;

    protected ?int $privateAttachmentCount;

    protected ?bool $isDuplicate;

    protected ?bool $archived;

    protected ?string $errorText;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }

    public function getType(): ?SmartTransferDocumentType {
        return $this->type ?? null;
    }

    public function getSubType(): ?int {
        return $this->subType ?? null;
    }

    public function getStatus(): ?SmartTransferDocumentStatus {
        return $this->status ?? null;
    }

    public function getAmount(): ?float {
        return $this->amount ?? null;
    }

    public function getReference(): ?string {
        return $this->reference ?? null;
    }

    public function getCustomerNumber(): ?string {
        return $this->customerNumber ?? null;
    }

    public function getDocDate(): ?string {
        return $this->docDate ?? null;
    }

    public function getMatchField(): ?string {
        return $this->matchField ?? null;
    }

    public function getCustomField(): ?string {
        return $this->customField ?? null;
    }

    public function getCreated(): ?string {
        return $this->created ?? null;
    }

    public function getReadyForApi(): ?string {
        return $this->readyForApi ?? null;
    }

    public function getSender(): ?Party {
        return $this->sender ?? null;
    }

    public function getReceiver(): ?Party {
        return $this->receiver ?? null;
    }

    public function getPrivateCustomField1(): ?string {
        return $this->privateCustomField1 ?? null;
    }

    public function getPrivateCustomField2(): ?string {
        return $this->privateCustomField2 ?? null;
    }

    public function getWorkflowState(): ?string {
        return $this->workflowState ?? null;
    }

    public function getAttachmentCount(): ?int {
        return $this->attachmentCount ?? null;
    }

    public function getPrivateAttachmentCount(): ?int {
        return $this->privateAttachmentCount ?? null;
    }

    public function isDuplicate(): bool {
        return $this->isDuplicate ?? false;
    }

    public function isArchived(): bool {
        return $this->archived ?? false;
    }

    public function getErrorText(): ?string {
        return $this->errorText ?? null;
    }
}
