<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : StructureItem.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\StructureItems;

use Datev\Entities\DocumentManagement\Documents\DocumentLink;
use Datev\Enums\StructureItemType;
use Psr\Log\LoggerInterface;

class StructureItem extends BaseStructureItem {
    protected ?string $name;
    protected ?int $counter;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?int $size;
    protected ?StructureItemType $type;
    protected ?int $parent_counter;
    protected ?DocumentLink $document_link;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getCounter(): ?int {
        return $this->counter ?? null;
    }

    public function getType(): ?StructureItemType {
        return $this->type ?? null;
    }

    public function getParentCounter(): ?int {
        return $this->parent_counter ?? null;
    }

    public function getDocumentLink(): ?DocumentLink {
        return $this->document_link ?? null;
    }
}
