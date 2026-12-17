<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SerbiaDocument.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Serbia;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Datev\Enums\Online\{SmartTransferDocumentStatus, SmartTransferDocumentType};
use Psr\Log\LoggerInterface;

/**
 * Dokument im serbischen E-Rechnungssystem (SEF).
 */
class SerbiaDocument extends NamedEntity {
    protected ?int $id;

    protected ?SmartTransferDocumentType $type;

    protected ?int $subType;

    protected ?SmartTransferDocumentStatus $status;

    protected ?string $reference;

    protected ?string $docDate;

    protected ?string $matchField;

    protected ?string $customField;

    protected ?string $invoiceId;

    protected ?string $invoiceState;

    protected ?string $created;

    protected ?string $modified;

    protected ?string $comment;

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

    public function getReference(): ?string {
        return $this->reference ?? null;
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

    public function getInvoiceId(): ?string {
        return $this->invoiceId ?? null;
    }

    public function getInvoiceState(): ?string {
        return $this->invoiceState ?? null;
    }

    public function getCreated(): ?string {
        return $this->created ?? null;
    }

    public function getModified(): ?string {
        return $this->modified ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }
}
