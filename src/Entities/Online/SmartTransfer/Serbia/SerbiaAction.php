<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SerbiaAction.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer\Serbia;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Aktion auf ein SEF-Dokument: Dokument-ID und Begründung (Pflicht, mindestens drei Zeichen).
 */
class SerbiaAction extends NamedEntity {
    protected ?int $id;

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

    public function getComment(): ?string {
        return $this->comment ?? null;
    }
}
