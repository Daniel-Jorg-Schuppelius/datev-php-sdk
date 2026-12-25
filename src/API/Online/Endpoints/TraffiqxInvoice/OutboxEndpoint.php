<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OutboxEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\TraffiqxInvoice;

use Datev\Contracts\Abstracts\API\Online\TraffiqxScopedEndpointAbstract;
use Datev\Entities\Online\TraffiqxInvoice\Outbox\{DeliveryParameter, UploadResult};
use Psr\Http\Message\StreamInterface;

/**
 * traffiqx:invoice v1: Rechnungen über TRAFFIQX versenden (201).
 */
class OutboxEndpoint extends TraffiqxScopedEndpointAbstract {
    protected string $endpointSuffix = 'outbox';

    /**
     * Versendet eine ZUGFeRD-2.x-Rechnung (PDF).
     *
     * @param string|StreamInterface $pdf Teil "data"
     */
    public function uploadZugferd(string|StreamInterface $pdf, string $filename, ?DeliveryParameter $deliveryParams = null): ?UploadResult {
        return $this->logDebugWithTimer(
            fn () => $this->send('zugferd-data', [['name' => 'data', 'contents' => $pdf, 'filename' => $filename, 'headers' => ['Content-Type' => 'application/pdf']]], $deliveryParams),
            "Uploading ZUGFeRD invoice '{$filename}'"
        );
    }

    /**
     * Versendet strukturierte Rechnungsdaten (UBL oder CII) mit ihrer PDF-Ansicht.
     *
     * @param string|StreamInterface $xml Teil "data"
     * @param string|StreamInterface $pdf Teil "view_component"
     */
    public function uploadStructuredData(string|StreamInterface $xml, string $xmlFilename, string|StreamInterface $pdf, string $pdfFilename, ?DeliveryParameter $deliveryParams = null): ?UploadResult {
        return $this->logDebugWithTimer(
            fn () => $this->send('structured-data', [
                ['name' => 'data', 'contents' => $xml, 'filename' => $xmlFilename, 'headers' => ['Content-Type' => 'application/xml']],
                ['name' => 'view_component', 'contents' => $pdf, 'filename' => $pdfFilename, 'headers' => ['Content-Type' => 'application/pdf']],
            ], $deliveryParams),
            "Uploading structured invoice '{$xmlFilename}'"
        );
    }

    /**
     * @param array<int, array<string, mixed>> $multipart
     */
    private function send(string $resource, array $multipart, ?DeliveryParameter $deliveryParams): ?UploadResult {
        if ($deliveryParams !== null) {
            $multipart[] = ['name' => 'delivery_params', 'contents' => json_encode(self::payload($deliveryParams), JSON_THROW_ON_ERROR), 'headers' => ['Content-Type' => 'application/json']];
        }

        $response = $this->postMultipartRequest($multipart, "{$this->getEndpointUrl()}/{$resource}", 201, $this->withAppHeader(), ['retry_non_idempotent' => false]);
        $body = (string) $response->getBody();

        return ($body === '' || $body === '[]') ? null : UploadResult::fromJson($body, self::$logger);
    }
}
