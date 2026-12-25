<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Bank.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\ClientMasterData\Banks;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use APIToolkit\Entities\Bank\BIC;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Datev\Entities\ClientMasterData\CountryCodes\Code\CountryCode;
use Psr\Log\LoggerInterface;

class Bank extends NamedEntity implements IdentifiableNamedEntityInterface {
    use DateOnlyFormat;

    protected ?BankID $id;
    protected ?string $bank_code;
    protected ?BIC $bic;
    protected ?string $city;
    protected ?CountryCode $country_code;
    protected ?string $name;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $surrogate_name;
    protected ?bool $standard;
    protected ?DateTime $timestamp;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?BankID {
        return $this->id ?? null;
    }

    public function getBankCode(): ?string {
        return $this->bank_code ?? null;
    }

    public function getBIC(): ?BIC {
        return $this->bic ?? null;
    }

    public function getCity(): ?string {
        return $this->city ?? null;
    }

    public function getCountryCode(): ?CountryCode {
        return $this->country_code ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getSurrogateName(): ?string {
        return $this->surrogate_name ?? null;
    }

    public function isStandard(): bool {
        return $this->standard ?? false;
    }

    public function getTimestamp(): ?DateTime {
        return $this->timestamp ?? null;
    }
}
