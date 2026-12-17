<?php
/*
 * Created on   : Fri Jul 03 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OnlineService.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online;

/**
 * Registry aller DATEV-Online-Dienste (Cloud-APIs).
 *
 * Kapselt die dienstspezifischen Fakten aus den OpenAPI-Dokumenten in
 * docs/OpenAPI/Online: Host, Basispfad (Produktion/Sandbox), die dokumentierte
 * Schreibweise der API-Key-Header sowie den Dateinamen der Spezifikation.
 */
enum OnlineService: string {
    case AccountingClients = 'accounting-clients';
    case AccountingDocuments = 'accounting-documents';
    case AccountingDxsoJobs = 'accounting-dxso-jobs';
    case AccountingExtfFiles = 'accounting-extf-files';
    case AccountingDataExchange = 'accounting-data-exchange';
    case CashRegister = 'cashregister';
    case HrEau = 'eau';
    case HrExchange = 'hr-exchange';
    case HrExports = 'hr-exports';
    case HrFiles = 'hr-files';
    case HrPayrollReports = 'hr-payrollreports';
    case HrDocuments = 'hr-documents';
    case MasterClientsHealth = 'master-data-master-clients';
    case MyTaxHealth = 'mytax-income-tax-documents';
    case MasterClients = 'master-clients';
    case MyTaxIncomeTaxDocuments = 'mytax';
    case AccountingFileImport = 'accounting-file-import';
    case PropertyTaxFiles = 'property-tax';
    case SmartTransferInbound = 'b4value-smarttransfer-inbound';
    case SmartTransferOutbound = 'b4value-smarttransfer-outbound';
    case TraffiqxInvoice = 'traffiqx-invoice';
    case HrDocumentsHealth = 'hr-documents-health';
    case HrExchangeHealth = 'hr-exchange-health';
    case HrFilesHealth = 'hr-files-health';
    case HrEauSandbox = 'eau-sandbox';

    /**
     * Schema + Host des Dienstes (ohne Pfad).
     */
    public function host(): string {
        $subdomain = match ($this) {
            self::MasterClients => 'master-data-master-clients',
            self::MyTaxIncomeTaxDocuments => 'mytax-income-tax-documents',
            self::HrDocumentsHealth => 'hr-documents',
            self::HrExchangeHealth => 'hr-exchange',
            self::HrFilesHealth => 'hr-files',
            self::HrEauSandbox => 'eau',
            default => $this->value,
        };

        return "https://{$subdomain}.api.datev.de";
    }

    /**
     * Basispfad des Dienstes, z. B. "/platform/v2" bzw. "/platform-sandbox/v2".
     *
     * Bei HrFiles liegt die Version innerhalb der Ressourcenpfade (v1/clients/...),
     * bei MyTaxHealth gibt es keine Version im Serverpfad.
     */
    public function basePath(bool $sandbox = false): string {
        // property-tax nennt seine Sandbox abweichend /datev-sandbox.
        $platform = match (true) {
            !$sandbox => '/platform',
            $this === self::PropertyTaxFiles => '/datev-sandbox',
            default => '/platform-sandbox',
        };

        return $platform . match ($this) {
            self::AccountingClients,
            self::AccountingDocuments,
            self::AccountingDxsoJobs,
            self::AccountingFileImport,
            self::CashRegister,
            self::MyTaxHealth,
            self::PropertyTaxFiles => '/v2',
            self::AccountingExtfFiles,
            self::MasterClients,
            self::MasterClientsHealth => '/v3',
            self::SmartTransferInbound,
            self::SmartTransferOutbound => '/v1.2',
            self::HrEauSandbox => '/v1-sandbox',
            self::HrFiles,
            self::HrFilesHealth,
            self::HrExchangeHealth => '',
            default => '/v1',
        };
    }

    /**
     * Dokumentierte Schreibweise des API-Key-Headers für die DATEV-Client-Id.
     * HTTP-Header sind case-insensitiv; die Schreibweise folgt der jeweiligen Spezifikation.
     */
    public function clientIdHeader(): string {
        return match ($this) {
            self::AccountingDataExchange,
            self::MyTaxHealth,
            self::MyTaxIncomeTaxDocuments => 'x-datev-client-id',
            self::HrEau,
            self::HrDocuments,
            self::HrDocumentsHealth,
            self::HrExchangeHealth,
            self::HrFilesHealth,
            self::SmartTransferInbound,
            self::SmartTransferOutbound,
            self::TraffiqxInvoice => 'X-Datev-Client-ID',
            self::HrEauSandbox => 'X-Datev-Client-ID-sandbox',
            self::HrExchange,
            self::HrExports,
            self::HrFiles,
            self::HrPayrollReports,
            self::PropertyTaxFiles => 'X-Datev-Client-Id',
            default => 'X-DATEV-Client-Id',
        };
    }

    /**
     * Dokumentierte Schreibweise des API-Key-Headers für das DATEV-Client-Secret.
     */
    public function clientSecretHeader(): string {
        return match ($this) {
            self::AccountingDataExchange,
            self::MyTaxHealth,
            self::MyTaxIncomeTaxDocuments => 'x-datev-client-secret',
            self::HrEau,
            self::HrDocuments,
            self::HrDocumentsHealth,
            self::HrExchange,
            self::HrExchangeHealth,
            self::HrExports,
            self::HrFiles,
            self::HrFilesHealth,
            self::HrPayrollReports,
            self::PropertyTaxFiles,
            self::SmartTransferInbound,
            self::SmartTransferOutbound,
            self::TraffiqxInvoice => 'X-Datev-Client-Secret',
            self::HrEauSandbox => 'X-Datev-Client-Secret',
            default => 'X-DATEV-Client-Secret',
        };
    }

    /**
     * Dateinamen-Präfix der zugehörigen OpenAPI-Spezifikation in docs/OpenAPI/Online.
     * Auf das Präfix folgt die Versionsnummer; so bleibt es versionsunabhängig und
     * "hr_exchange-" trifft nicht "hr_exchange-health-…".
     */
    public function specFilePattern(): string {
        return match ($this) {
            self::AccountingClients => 'accounting-clients-',
            self::AccountingDocuments => 'accounting_documents-',
            self::AccountingDxsoJobs => 'accounting_dxso-jobs-',
            self::AccountingExtfFiles => 'accounting_extf-files-',
            self::AccountingDataExchange => 'Accounting Data Exchange-',
            self::CashRegister => 'cashregister_import-',
            self::HrEau => 'hr_eau-',
            self::HrExchange => 'hr_exchange-',
            self::HrExports => 'hr_exports-',
            self::HrFiles => 'hr_files-',
            self::HrPayrollReports => 'hr_payrollreports-',
            self::HrDocuments => 'DATEV Datenservice Dokumente Personalwirtschaft - REST-API-',
            self::MasterClientsHealth => 'master-data_master-clients-health-',
            self::MyTaxHealth => 'my-tax_mytax-income-tax-documents-health-',
            self::MasterClients => 'master-data_master-clients-',
            self::MyTaxIncomeTaxDocuments => 'my-tax_income-tax-documents-',
            self::AccountingFileImport => 'accounting_file-import-',
            self::PropertyTaxFiles => 'property-tax-files_upload-',
            self::SmartTransferInbound => 'smarttransfer_inbound-',
            self::SmartTransferOutbound => 'smarttransfer_outbound-',
            self::TraffiqxInvoice => 'traffiqx_invoice-',
            self::HrDocumentsHealth => 'DATEV Datenservice Dokumente Personalwirtschaft - Health-API-',
            self::HrExchangeHealth => 'hr_exchange-health-',
            self::HrFilesHealth => 'hr_files-health-',
            self::HrEauSandbox => 'hr_eau-sandbox-',
        };
    }

    /**
     * Verzeichnis-/Domainname für Endpoints, Entities und Tests (z. B. "AccountingClients").
     */
    public function domain(): string {
        return $this->name;
    }

    /**
     * Domain-Schlüssel für den OpenApiMockGenerator (z. B. "online-accounting-clients").
     */
    public function mockDomain(): string {
        return 'online-' . $this->value;
    }
}
