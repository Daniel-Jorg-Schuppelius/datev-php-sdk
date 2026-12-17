<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ODataQuery.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer;

/**
 * OData-Abfrage für die Listen von DATEV SmartTransfer, z. B.
 * new ODataQuery(filter: 'id gt 445566', orderBy: 'id desc', top: 50).
 *
 * Ohne $top liefert die API laut Spec höchstens 100 Einträge.
 */
final class ODataQuery {
    public function __construct(
        public readonly ?string $select = null,
        public readonly ?string $filter = null,
        public readonly ?string $orderBy = null,
        public readonly ?int $top = null,
        public readonly ?int $skip = null,
        public readonly ?bool $count = null,
    ) {}

    /**
     * Query-Parameter mit OData-Namen; nicht gesetzte Optionen fehlen.
     *
     * @return array<string, string|int|bool>
     */
    public function toQuery(): array {
        return array_filter([
            '$select' => $this->select,
            '$filter' => $this->filter,
            '$orderby' => $this->orderBy,
            '$top' => $this->top,
            '$skip' => $this->skip,
            '$count' => $this->count,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
