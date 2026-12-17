<?php
/*
 * Created on   : Fri Jul 03 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OnlineServiceTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\API\Online;

use Datev\API\Online\OnlineService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\OpenApiSpecs;

class OnlineServiceTest extends TestCase {
    /**
     * Erwartete Werte gemäß den OpenAPI-Spezifikationen in docs/OpenAPI/Online.
     *
     * @return array<string, array{OnlineService, string, string, string}>
     */
    public static function serviceProvider(): array {
        return [
            'accounting-clients' => [OnlineService::AccountingClients, 'https://accounting-clients.api.datev.de', '/platform/v2', 'X-DATEV-Client-Id'],
            'accounting-documents' => [OnlineService::AccountingDocuments, 'https://accounting-documents.api.datev.de', '/platform/v2', 'X-DATEV-Client-Id'],
            'accounting-dxso-jobs' => [OnlineService::AccountingDxsoJobs, 'https://accounting-dxso-jobs.api.datev.de', '/platform/v2', 'X-DATEV-Client-Id'],
            'accounting-extf-files' => [OnlineService::AccountingExtfFiles, 'https://accounting-extf-files.api.datev.de', '/platform/v3', 'X-DATEV-Client-Id'],
            'accounting-data-exchange' => [OnlineService::AccountingDataExchange, 'https://accounting-data-exchange.api.datev.de', '/platform/v1', 'x-datev-client-id'],
            'cashregister' => [OnlineService::CashRegister, 'https://cashregister.api.datev.de', '/platform/v2', 'X-DATEV-Client-Id'],
            'eau' => [OnlineService::HrEau, 'https://eau.api.datev.de', '/platform/v1', 'X-Datev-Client-ID'],
            'hr-exchange' => [OnlineService::HrExchange, 'https://hr-exchange.api.datev.de', '/platform/v1', 'X-Datev-Client-Id'],
            'hr-exports' => [OnlineService::HrExports, 'https://hr-exports.api.datev.de', '/platform/v1', 'X-Datev-Client-Id'],
            'hr-files' => [OnlineService::HrFiles, 'https://hr-files.api.datev.de', '/platform', 'X-Datev-Client-Id'],
            'hr-payrollreports' => [OnlineService::HrPayrollReports, 'https://hr-payrollreports.api.datev.de', '/platform/v1', 'X-Datev-Client-Id'],
            'hr-documents' => [OnlineService::HrDocuments, 'https://hr-documents.api.datev.de', '/platform/v1', 'X-Datev-Client-ID'],
            'master-clients-health' => [OnlineService::MasterClientsHealth, 'https://master-data-master-clients.api.datev.de', '/platform/v3', 'X-DATEV-Client-Id'],
            'mytax-health' => [OnlineService::MyTaxHealth, 'https://mytax-income-tax-documents.api.datev.de', '/platform/v2', 'x-datev-client-id'],
            'master-clients' => [OnlineService::MasterClients, 'https://master-data-master-clients.api.datev.de', '/platform/v3', 'X-DATEV-Client-Id'],
            'mytax' => [OnlineService::MyTaxIncomeTaxDocuments, 'https://mytax-income-tax-documents.api.datev.de', '/platform/v1', 'x-datev-client-id'],
            'accounting-file-import' => [OnlineService::AccountingFileImport, 'https://accounting-file-import.api.datev.de', '/platform/v2', 'X-DATEV-Client-Id'],
            'smarttransfer-inbound' => [OnlineService::SmartTransferInbound, 'https://b4value-smarttransfer-inbound.api.datev.de', '/platform/v1.2', 'X-Datev-Client-ID'],
            'smarttransfer-outbound' => [OnlineService::SmartTransferOutbound, 'https://b4value-smarttransfer-outbound.api.datev.de', '/platform/v1.2', 'X-Datev-Client-ID'],
            'traffiqx-invoice' => [OnlineService::TraffiqxInvoice, 'https://traffiqx-invoice.api.datev.de', '/platform/v1', 'X-Datev-Client-ID'],
            'hr-documents-health' => [OnlineService::HrDocumentsHealth, 'https://hr-documents.api.datev.de', '/platform/v1', 'X-Datev-Client-ID'],
            'hr-exchange-health' => [OnlineService::HrExchangeHealth, 'https://hr-exchange.api.datev.de', '/platform', 'X-Datev-Client-ID'],
            'hr-files-health' => [OnlineService::HrFilesHealth, 'https://hr-files.api.datev.de', '/platform', 'X-Datev-Client-ID'],
            'eau-sandbox' => [OnlineService::HrEauSandbox, 'https://eau.api.datev.de', '/platform/v1-sandbox', 'X-Datev-Client-ID-sandbox'],
        ];
    }

    #[DataProvider('serviceProvider')]
    public function test_service_metadata(OnlineService $service, string $host, string $basePath, string $clientIdHeader): void {
        $this->assertSame($host, $service->host());
        $this->assertSame($basePath, $service->basePath());
        $this->assertSame($clientIdHeader, $service->clientIdHeader());
    }

    #[DataProvider('serviceProvider')]
    public function test_sandbox_base_path(OnlineService $service, string $host, string $basePath, string $clientIdHeader): void {
        $expected = str_replace('/platform', '/platform-sandbox', $basePath);
        $this->assertSame($expected, $service->basePath(true));
    }

    public function test_property_tax_names_its_sandbox_differently(): void {
        $this->assertSame('https://property-tax.api.datev.de', OnlineService::PropertyTaxFiles->host());
        $this->assertSame('/platform/v2', OnlineService::PropertyTaxFiles->basePath());
        $this->assertSame('/datev-sandbox/v2', OnlineService::PropertyTaxFiles->basePath(true));
    }

    /**
     * Host, Basispfade und Header jedes Dienstes stehen so in seiner Spezifikation.
     */
    public function test_every_service_matches_its_spec(): void {
        foreach (OnlineService::cases() as $service) {
            $spec = OpenApiSpecs::load(OpenApiSpecs::online($service));
            $this->assertIsArray($spec, "Keine Spezifikation für {$service->name} (Präfix: {$service->specFilePattern()})");

            // Swagger 2 (cashregister) nennt nur den Produktionsserver über host und basePath.
            $servers = isset($spec['host'])
                ? ['https://' . $spec['host'] . rtrim((string) ($spec['basePath'] ?? ''), '/')]
                : array_map(static fn (array $server): string => rtrim((string) $server['url'], '/'), $spec['servers'] ?? []);
            $this->assertContains($service->host() . $service->basePath(), $servers, $service->name);
            if (count($servers) > 1) {
                $this->assertContains($service->host() . $service->basePath(true), $servers, "{$service->name} (Sandbox)");
            }

            $headers = [];
            foreach ($spec['components']['securitySchemes'] ?? $spec['securityDefinitions'] ?? [] as $scheme) {
                if (($scheme['type'] ?? '') === 'apiKey') {
                    $headers[] = $scheme['name'];
                }
            }
            $this->assertContains($service->clientIdHeader(), $headers, $service->name);
        }
    }

    public function test_secret_header_matches_id_header_casing(): void {
        foreach (OnlineService::cases() as $service) {
            $idPrefix = substr($service->clientIdHeader(), 0, strlen('X-DATEV-Client'));
            $secretPrefix = substr($service->clientSecretHeader(), 0, strlen('X-DATEV-Client'));
            $this->assertSame($idPrefix, $secretPrefix, "Header casing mismatch for {$service->value}");
        }
    }

    public function test_domain_names_are_unique(): void {
        $domains = array_map(fn (OnlineService $service) => $service->domain(), OnlineService::cases());
        $this->assertSame($domains, array_unique($domains));
        $this->assertCount(25, $domains);
    }
}
