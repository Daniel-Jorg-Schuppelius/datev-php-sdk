<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountingEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Desktop\Accounting;

use APIToolkit\Contracts\Abstracts\NamedValues;
use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Entities\ID;
use APIToolkit\Exceptions\ConflictException;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\Accounting\BatchResponses\BatchResponseMessage;

/**
 * Schreibwege der Buchhaltungs-API. DATEV antwortet mit 200, wenn es Hinweise oder
 * Fehlermeldungen gibt, sonst mit 204.
 */
abstract class AccountingEndpointAbstract extends EndpointAbstract {
    /**
     * Felder, die DATEV selbst führt und die laut Spec weder im POST noch im PUT stehen dürfen.
     *
     * @var list<string>
     */
    protected array $serverOwnedFields = [];

    /**
     * Legt ein Objekt an und liefert seine ID aus dem Link-Header. Die ID vergibt DATEV;
     * die Spec verbietet sie im POST.
     */
    protected function createObject(string $urlPath, NamedEntityInterface $entity): ?string {
        $payload = $this->writable(self::payload($entity));
        unset($payload['id']);

        return $this->createResource($urlPath, $payload, [200, 204])['id'];
    }

    /**
     * Mit $id folgt die ID im Body dem Pfad: Die Spec verlangt sie dort beim PUT.
     *
     * @param array<string, mixed> $options Weitere Request-Optionen, z. B. idempotent
     */
    protected function updateObject(string $urlPath, NamedEntityInterface $entity, ?ID $id = null, array $options = []): bool {
        $payload = $this->writable(self::payload($entity));
        if ($id !== null) {
            $payload = ['id' => $id->toString()] + $payload;
        }

        parent::putContents($payload, $options, $urlPath, [200, 204]);

        return true;
    }

    /**
     * PUT auf eine Liste als merge-patch. Auch eine Antwort mit 201 kann gescheiterte
     * Sätze enthalten, 409 trägt dieselbe Antwort; welche, steht in getFailed(). Die Liste
     * legt auch an und wird deshalb nicht wiederholt.
     *
     * @param NamedValues<NamedEntityInterface> $values
     */
    protected function updateObjects(string $urlPath, NamedValues $values): ?BatchResponseMessage {
        $payload = array_map(fn (mixed $item): mixed => is_array($item) ? $this->writable($item) : $item, self::payload($values));
        $options = ['headers' => ['Content-Type' => 'application/merge-patch+json'], 'idempotent' => false, 'retry_non_idempotent' => false];
        $response = $this->batchContents(fn (): string => parent::putContents($payload, $options, $urlPath, [201, 409]));

        if ($response === '' || $response === '[]') {
            return null;
        }

        return BatchResponseMessage::fromJson($response, self::$logger);
    }

    /**
     * Listen beantwortet DATEV auch mit 409 samt Ergebnis je Satz. Der Client meldet jeden Status
     * ab 400 als Ausnahme; hier zählt der Body, damit der Aufrufer die gescheiterten Sätze sieht
     * und nicht die ganze Liste noch einmal sendet. Ein 409 ohne solchen Body bleibt eine Ausnahme.
     *
     * @param callable(): string $request
     */
    protected function batchContents(callable $request): string {
        try {
            return $request();
        } catch (ConflictException $e) {
            $content = $e->getContent() ?? '';
            $decoded = json_decode($content, true);
            if (!is_array($decoded) || (!isset($decoded['succeeded']) && !isset($decoded['failed']))) {
                throw $e;
            }

            return $content;
        }
    }

    /**
     * @param array<int|string, mixed> $payload
     * @return array<int|string, mixed>
     */
    private function writable(array $payload): array {
        return array_diff_key($payload, array_flip($this->serverOwnedFields));
    }
}
