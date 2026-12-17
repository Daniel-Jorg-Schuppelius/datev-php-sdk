<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentInfo.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Documents;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Online\SmartTransfer\Notifications\Notifications;
use Datev\Enums\Online\{SmartTransferDocumentStatus, SmartTransferDocumentType};
use Psr\Log\LoggerInterface;

/**
 * Detailangaben zu einem Dokument samt Anhang-IDs. Die Spec führt die Schlagworte
 * (tags) als Liste von NotificationModel.
 */
class DocumentInfo extends NamedEntity {
    protected ?Notifications $tags;

    protected ?string $privateCustomField1;

    protected ?string $privateCustomField2;

    protected ?string $workflowState;

    /** @var array<int, int>|null */
    protected ?array $publicAttachmentIds;

    protected ?int $publicAttachmentsCount;

    /** @var array<int, int>|null */
    protected ?array $privateAttachmentIds;

    protected ?int $privateAttachmentsCount;

    protected ?int $id;

    protected ?SmartTransferDocumentType $type;

    protected ?SmartTransferDocumentStatus $status;

    protected ?int $subType;

    protected ?float $amount;

    protected ?string $reference;

    protected ?string $customerNumber;

    protected ?string $docDate;

    protected ?bool $isDuplicate;

    protected ?string $matchField;

    protected ?string $customField;

    protected ?string $created;

    protected ?string $readyForAPI;

    protected ?bool $archived;

    protected ?string $errorText;

    protected ?Party $sender;

    protected ?Party $receiver;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getTags(): ?Notifications {
        return $this->tags ?? null;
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

    /**
     * @return array<int, int>|null
     */
    public function getPublicAttachmentIds(): ?array {
        return $this->publicAttachmentIds ?? null;
    }

    public function getPublicAttachmentsCount(): ?int {
        return $this->publicAttachmentsCount ?? null;
    }

    /**
     * @return array<int, int>|null
     */
    public function getPrivateAttachmentIds(): ?array {
        return $this->privateAttachmentIds ?? null;
    }

    public function getPrivateAttachmentsCount(): ?int {
        return $this->privateAttachmentsCount ?? null;
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }

    public function getType(): ?SmartTransferDocumentType {
        return $this->type ?? null;
    }

    public function getStatus(): ?SmartTransferDocumentStatus {
        return $this->status ?? null;
    }

    public function getSubType(): ?int {
        return $this->subType ?? null;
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

    public function isDuplicate(): bool {
        return $this->isDuplicate ?? false;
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
        return $this->readyForAPI ?? null;
    }

    public function isArchived(): bool {
        return $this->archived ?? false;
    }

    public function getErrorText(): ?string {
        return $this->errorText ?? null;
    }

    public function getSender(): ?Party {
        return $this->sender ?? null;
    }

    public function getReceiver(): ?Party {
        return $this->receiver ?? null;
    }
}
