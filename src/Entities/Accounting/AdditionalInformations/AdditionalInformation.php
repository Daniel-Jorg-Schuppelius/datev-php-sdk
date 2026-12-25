<?php
/*
 * Created on   : Sun Nov 03 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AdditionalInformation.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\AdditionalInformations;

use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class AdditionalInformation extends NamedEntity {
    /** Grenzen der Accounting-Spec (OpenApiEntityContractTest vergleicht sie). */
    protected const LIMITS = [
        'additional_information_type' => ['required' => true, 'maxLength' => 20],
        'additional_information_content' => ['required' => true, 'maxLength' => 210],
    ];

    protected ?string $additional_information_type;
    protected ?string $additional_information_content;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getAdditionalInformationType(): ?string {
        return $this->additional_information_type ?? null;
    }

    public function getAdditionalInformationContent(): ?string {
        return $this->additional_information_content ?? null;
    }
}
