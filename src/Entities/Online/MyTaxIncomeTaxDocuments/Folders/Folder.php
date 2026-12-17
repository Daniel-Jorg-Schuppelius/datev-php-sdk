<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Folder.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MyTaxIncomeTaxDocuments\Folders;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Belegordner eines Steuerjahres mit seinen Unterordnern.
 */
class Folder extends NamedEntity {
    protected ?string $id;

    protected ?string $name;

    protected ?Folders $sub_folders;

    protected ?bool $main_folder;

    protected ?string $folder_key;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getSubFolders(): ?Folders {
        return $this->sub_folders ?? null;
    }

    public function isMainFolder(): bool {
        return $this->main_folder ?? false;
    }

    public function getFolderKey(): ?string {
        return $this->folder_key ?? null;
    }
}
