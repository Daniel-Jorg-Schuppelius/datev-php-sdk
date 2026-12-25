<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Department.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Law\Departments;

use APIToolkit\Entities\GUID;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Law\Causes\Causes;
use Psr\Log\LoggerInterface;

class Department extends NamedEntity {
    protected ?GUID $id;
    protected ?int $number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $short_name;
    protected ?string $name;
    protected ?Causes $causes;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?GUID {
        return $this->id ?? null;
    }

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getShortName(): ?string {
        return $this->short_name ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getCauses(): ?Causes {
        return $this->causes ?? null;
    }
}
