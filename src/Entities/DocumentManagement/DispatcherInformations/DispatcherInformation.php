<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DispatcherInformation.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\DispatcherInformations;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class DispatcherInformation extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?ExternalDocumentID $external_id;
    protected string $application;
    protected string $comment;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?ExternalDocumentID {
        return $this->external_id ?? null;
    }

    public function getApplication(): ?string {
        return $this->application ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }
}
