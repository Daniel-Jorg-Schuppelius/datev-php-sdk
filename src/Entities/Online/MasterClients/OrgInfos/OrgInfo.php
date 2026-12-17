<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OrgInfo.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\OrgInfos;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Geschäftspartner mit seinen Datenbeständen.
 */
class OrgInfo extends NamedEntity {
    protected ?BusinessPartner $business_partner;

    protected ?OrgInfoDataEnvironments $data_environments;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getBusinessPartner(): ?BusinessPartner {
        return $this->business_partner ?? null;
    }

    public function getDataEnvironments(): ?OrgInfoDataEnvironments {
        return $this->data_environments ?? null;
    }
}
