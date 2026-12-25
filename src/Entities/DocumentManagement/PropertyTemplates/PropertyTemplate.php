<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PropertyTemplate.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\PropertyTemplates;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class PropertyTemplate extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?PropertyTemplateID $id;
    protected ?string $name;
    protected ?int $document_class;
    protected ?string $supplement;
    protected ?int $inbox_document_type_number;
    protected ?int $outbox_document_type_number;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?PropertyTemplateID {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getDocumentClass(): ?int {
        return $this->document_class ?? null;
    }

    public function getSupplement(): ?string {
        return $this->supplement ?? null;
    }

    public function getInboxDocumentTypeNumber(): ?int {
        return $this->inbox_document_type_number ?? null;
    }

    public function getOutboxDocumentTypeNumber(): ?int {
        return $this->outbox_document_type_number ?? null;
    }
}
