<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : KsefInboundDetails.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransferInbound\Poland;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * KSeF-Angaben (Polen) zu einem empfangenen Dokument. Die Spec schreibt die Felder
 * kSefNumber und kSerNumberAssignmentDate, anders als smarttransfer:outbound.
 */
class KsefInboundDetails extends NamedEntity {
    protected ?string $upo;

    protected ?string $kSefNumber;

    protected ?string $kSerNumberAssignmentDate;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getUpo(): ?string {
        return $this->upo ?? null;
    }

    public function getKsefNumber(): ?string {
        return $this->kSefNumber ?? null;
    }

    public function getKsefNumberAssignmentDate(): ?string {
        return $this->kSerNumberAssignmentDate ?? null;
    }
}
