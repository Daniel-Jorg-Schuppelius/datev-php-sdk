<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EchoResponse.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Diagnostics\EchoResponse;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class EchoResponse extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?EchoResponseID $id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $echo_message;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?EchoResponseID {
        return $this->id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getEchoMessage(): ?string {
        return $this->echo_message ?? null;
    }
}
