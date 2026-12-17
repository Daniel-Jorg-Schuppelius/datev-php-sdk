<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentContent.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Documents;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Inhalt eines Anhangs (DocumentContentEntity); data ist Base64-kodiert.
 */
class DocumentContent extends NamedEntity {
    protected ?int $id;

    protected ?int $messageId;

    protected ?string $contentType;

    protected ?string $subType;

    protected ?string $created;

    protected ?string $modified;

    protected ?string $version;

    protected ?int $pageIndex;

    protected ?bool $original;

    protected ?string $data;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }

    public function getMessageId(): ?int {
        return $this->messageId ?? null;
    }

    public function getContentType(): ?string {
        return $this->contentType ?? null;
    }

    public function getSubType(): ?string {
        return $this->subType ?? null;
    }

    public function getCreated(): ?string {
        return $this->created ?? null;
    }

    public function getModified(): ?string {
        return $this->modified ?? null;
    }

    public function getVersion(): ?string {
        return $this->version ?? null;
    }

    public function getPageIndex(): ?int {
        return $this->pageIndex ?? null;
    }

    public function isOriginal(): bool {
        return $this->original ?? false;
    }

    public function getData(): ?string {
        return $this->data ?? null;
    }
}
