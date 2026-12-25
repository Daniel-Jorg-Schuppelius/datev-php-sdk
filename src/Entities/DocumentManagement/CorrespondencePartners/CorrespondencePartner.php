<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CorrespondencePartner.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\CorrespondencePartners;

use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class CorrespondencePartner extends NamedEntity {
    protected ?string $domain;
    protected ?CorrespondencePartnerLink $link;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /**
     * @return array<array-key, mixed>
     */
    public function toArray(): array {
        return array_filter([
            'domain' => $this->getDomain(),
            'link' => $this->getLink()?->getValue(),
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function getDomain(): ?string {
        return $this->domain ?? null;
    }

    public function getLink(): ?CorrespondencePartnerLink {
        return $this->link ?? null;
    }
}
