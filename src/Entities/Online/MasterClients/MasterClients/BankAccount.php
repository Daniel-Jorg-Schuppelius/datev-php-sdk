<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BankAccount.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Bankverbindung.
 */
class BankAccount extends NamedEntity {
    protected ?string $id;

    protected ?string $bank_account_number;

    protected ?string $bank_code;

    protected ?string $bank_name;

    protected ?string $bic;

    protected ?string $country_code;

    protected ?string $differing_account_holder;

    protected ?string $iban;

    protected ?string $note;

    protected ?string $valid_from;

    protected ?string $valid_to;

    protected ?bool $currently_valid;

    protected ?bool $is_main_bank_account;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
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

    public function getBic(): ?string {
        return $this->bic ?? null;
    }

    public function getCountryCode(): ?string {
        return $this->country_code ?? null;
    }

    public function getDifferingAccountHolder(): ?string {
        return $this->differing_account_holder ?? null;
    }

    public function getIban(): ?string {
        return $this->iban ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getValidFrom(): ?string {
        return $this->valid_from ?? null;
    }

    public function getValidTo(): ?string {
        return $this->valid_to ?? null;
    }

    public function isCurrentlyValid(): bool {
        return $this->currently_valid ?? false;
    }

    public function isMainBankAccount(): bool {
        return $this->is_main_bank_account ?? false;
    }
}
