<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Reason.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Payroll\BatchResponse\Failed;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Common\AdditionalMessages\AdditionalMessages;
use Datev\Entities\Common\RequestID;
use Psr\Log\LoggerInterface;

class Reason extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?string $error;
    protected ?string $error_description;
    protected ?RequestID $request_id;
    protected ?AdditionalMessages $additional_messages;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?RequestID {
        return $this->request_id ?? null;
    }

    public function getError(): ?string {
        return $this->error ?? null;
    }

    public function getErrorDescription(): ?string {
        return $this->error_description ?? null;
    }

    public function getAdditionalMessages(): ?AdditionalMessages {
        return $this->additional_messages ?? null;
    }
}
