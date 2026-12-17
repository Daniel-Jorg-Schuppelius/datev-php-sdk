<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : KsefOutboundDetails.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransferOutbound\Poland;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * KSeF-Angaben (Polen) zu einem gesendeten Dokument; upo ist die Empfangsbestätigung (Base64).
 */
class KsefOutboundDetails extends NamedEntity {
    protected ?string $upo;

    protected ?string $kSeFNumber;

    protected ?string $kSeFNumberAssignmentDate;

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
        return $this->kSeFNumber ?? null;
    }

    public function getKsefNumberAssignmentDate(): ?string {
        return $this->kSeFNumberAssignmentDate ?? null;
    }
}
