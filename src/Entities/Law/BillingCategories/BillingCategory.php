<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BillingCategory.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Law\BillingCategories;

use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class BillingCategory extends NamedEntity {
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?int $number;
    protected ?string $name;
    protected ?int $id;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }
}
