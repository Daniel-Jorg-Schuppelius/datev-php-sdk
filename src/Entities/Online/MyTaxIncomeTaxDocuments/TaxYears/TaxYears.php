<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TaxYears.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MyTaxIncomeTaxDocuments\TaxYears;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Angelegte und noch anlegbare Steuerjahre eines Mandanten.
 */
class TaxYears extends NamedEntity {
    /** @var list<int>|null */
    protected ?array $tax_years;

    /** @var list<int>|null */
    protected ?array $addable_tax_years;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /**
     * @return list<int>
     */
    public function getTaxYears(): array {
        return $this->tax_years ?? [];
    }

    /**
     * @return list<int>
     */
    public function getAddableTaxYears(): array {
        return $this->addable_tax_years ?? [];
    }
}
