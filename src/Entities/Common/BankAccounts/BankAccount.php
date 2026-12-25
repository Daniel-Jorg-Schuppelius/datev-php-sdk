<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BankAccount.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Common\BankAccounts;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use APIToolkit\Entities\Bank\{BIC, IBAN};
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\ClientMasterData\CountryCodes\Code\CountryCode;
use Psr\Log\LoggerInterface;

class BankAccount extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?BankAccountID $id;
    protected ?string $bank_account_number;
    protected ?string $bank_code;
    protected ?string $bank_name;
    protected ?BIC $bic;
    protected ?CountryCode $country_code;
    protected ?bool $currently_valid;
    protected ?string $differing_account_holder;
    protected ?IBAN $iban;
    protected ?bool $is_main_bank_account;
    protected ?string $note;
    protected ?DateTime $valid_from;
    protected ?DateTime $valid_to;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?BankAccountID {
        return $this->id ?? null;
    }

    public function getBankAccountNumber(): ?string {
        return $this->bank_account_number ?? null;
    }

    public function getBankCode(): ?string {
        return $this->bank_code ?? null;
    }

    public function getBankName(): ?string {
        return $this->bank_name ?? null;
    }

    public function getBIC(): ?BIC {
        return $this->bic ?? null;
    }

    public function getCountryCode(): ?CountryCode {
        return $this->country_code ?? null;
    }

    public function getDifferingAccountHolder(): ?string {
        return $this->differing_account_holder ?? null;
    }

    public function getIBAN(): ?IBAN {
        return $this->iban ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getValidFrom(): ?DateTime {
        return $this->valid_from ?? null;
    }

    public function getValidTo(): ?DateTime {
        return $this->valid_to ?? null;
    }

    public function isCurrentlyValid(): ?bool {
        return $this->currently_valid ?? null;
    }

    public function isMainBankAccount(): ?bool {
        return $this->is_main_bank_account ?? null;
    }
}
