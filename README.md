# DATEV PHP SDK

[![PHP Version](https://img.shields.io/badge/php-8.2%20|%208.3%20|%208.4%20|%208.5%20|%208.6-blue)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![Packagist](https://img.shields.io/packagist/v/daniel-jorg-schuppelius/datev-php-sdk)](https://packagist.org/packages/daniel-jorg-schuppelius/datev-php-sdk)

Ein PHP SDK für die **DATEV Desktop API** (DATEVconnect) und die **DATEV Online-APIs** (Cloud-Datenservices), das programmatischen Zugriff auf die deutsche Buchhaltungs- und Lohnabrechnungssoftware ermöglicht.

## 🚀 Features

- **Flexible Authentifizierung**: Basic Auth, Bearer Token und OAuth2 über austauschbare Authentication-Klassen
- **Domain-Driven Design**: Strikte Trennung zwischen API-Clients, Endpoints, Entities und Contracts
- **Jede Operation der DATEV-Spezifikationen**: 593 Operationen aus den 34 OpenAPI-Dokumenten des DATEV Developer Portals, lesend und schreibend. Ein Test hält die Vollständigkeit fest (siehe [Tests](#-tests)).
- **Über 120 Desktop-Endpoints** (DATEVconnect) mit 371 Operationen:
    - Buchhaltung (Accounting) - 34 Endpoints, 70 Operationen
    - Mandantenstammdaten (Client Master Data) - 19 Endpoints, 43 Operationen
    - Lohn & Gehalt (Payroll/HR) - 32 Endpoints, 125 Operationen
    - Dokumentenmanagement (DMS) - 11 Endpoints, 29 Operationen
    - Auftragsverwaltung (Order Management) - 21 Endpoints, 28 Operationen
    - Rechtswesen (Law) - 15 Endpoints, 33 Operationen
    - Öffentlicher Sektor (Public Sector) - 12 Endpoints, 26 Operationen
    - Identity & Access Management (SCIM) - 5 Endpoints, 15 Operationen
    - Diagnostics - 2 Endpoints, 2 Operationen
- **25 DATEV Online-Dienste (Cloud)** mit 222 Operationen:
    - accounting-clients, accounting:documents (Belegbilderservice), accounting:dxso-jobs, accounting:extf-files, accounting:file-import, Accounting Data Exchange (Buchungsdatenservice)
    - hr:exchange, hr:exports, hr:files, hr:payrollreports, hr:eau (auch Sandbox), Datenservice Dokumente Personalwirtschaft
    - master-data:master-clients, my-tax:income-tax-documents, property-tax-files:upload
    - cashregister:import (Kassenarchiv), traffiqx:invoice, smarttransfer:inbound und :outbound (E-Rechnung über b4value.net)
    - Health-Endpunkte (master-data, my-tax, hr:documents, hr:exchange, hr:files)
- **Async-Job-Unterstützung** (202 + Location, State-Polling, mehrstufige Jobs) über einen konfigurierbaren `JobPoller`

## 📋 Voraussetzungen

- PHP 8.2 bis 8.6
- DATEV Software mit aktivierter Desktop API (läuft standardmäßig auf Port 58452)
- Composer

## 📦 Installation

```bash
composer require daniel-jorg-schuppelius/datev-php-sdk
```

## ⚙️ Konfiguration

### Verbindung zur DATEV Desktop API

Die API läuft standardmäßig auf `https://127.0.0.1:58452`.

Der Client prüft das Zertifikat der DATEV-Installation. Ist es selbstsigniert, braucht er dessen PEM-Datei; der Host der Basis-URL muss im Zertifikat stehen:

```php
$client = new Client($authentication, 'https://127.0.0.1:58452', caBundle: '/etc/ssl/datev-desktop.pem');

// Nur zum Testen: ohne Prüfung kann jeder im Netzweg mitlesen
$client = new Client($authentication, 'https://127.0.0.1:58452', verifySSL: false);
```

Scheitert die Prüfung, endet der Aufruf mit einer Ausnahme, und das Log nennt diese beiden Wege.

### Authentifizierung

**HTTP Basic Auth (empfohlen):**

```php
use APIToolkit\API\Authentication\BasicAuthentication;
use Datev\API\Desktop\Client;

$authentication = new BasicAuthentication('Benutzer', 'Passwort');
$client = new Client($authentication, 'https://127.0.0.1:58452');
```

**Bearer Token Auth:**

```php
use APIToolkit\API\Authentication\BearerAuthentication;
use Datev\API\Desktop\Client;

$authentication = new BearerAuthentication(
    'your-api-key',
    ['X-Datev-Client-ID' => 'your-client-id']
);
$client = new Client($authentication, 'https://127.0.0.1:58452');
```

## 📚 Verwendung

### Beispiel: Mandanten abrufen (Accounting)

```php
use APIToolkit\API\Authentication\BasicAuthentication;
use Datev\API\Desktop\Client;
use Datev\API\Desktop\Endpoints\Accounting\ClientsEndpoint;

$client = new Client(new BasicAuthentication('user', 'password'));
$endpoint = new ClientsEndpoint($client);

// Alle Mandanten abrufen
$clients = $endpoint->get();

// Einzelnen Mandanten abrufen
$singleClient = $endpoint->get(id: $clientId);
```

### Beispiel: Mitarbeiter abrufen (Payroll)

```php
use APIToolkit\API\Authentication\BasicAuthentication;
use Datev\API\Desktop\Client;
use Datev\API\Desktop\Endpoints\Payroll\EmployeesEndpoint;
use Datev\Entities\Common\Clients\ClientID;

$client = new Client(new BasicAuthentication('user', 'password'));
$endpoint = new EmployeesEndpoint($client, clientID: new ClientID('<mandanten-guid>'));

// reference-date ist Pflicht; ohne Angabe nimmt search() das heutige Datum
$employees = $endpoint->search(['reference-date' => '2024-01-01']);
$employee  = $endpoint->get($employeeId, expand: 'all', referenceDate: new DateTime('2024-01-01'));
```

### Beispiel: Schreiben (Payroll)

```php
use Datev\API\Desktop\Endpoints\Payroll\MonthRecordsEndpoint;
use Datev\Entities\Common\Clients\ClientID;

$endpoint = new MonthRecordsEndpoint($client, clientID: new ClientID('<mandanten-guid>'));
$endpoint->setReferenceDate(new DateTime('2024-06-01'));   // reference-date geht an jeden Lese- und Schreibweg

$created = $endpoint->create($monthlyRecord);              // ?CreatedID
$result  = $endpoint->updateBatch($monthlyRecords);        // ?BatchResponse, auch wenn Sätze scheitern

if ($result?->getFailed()?->count()) {
    // abgelehnte Sätze mit Grund
}
```

Anlegende Aufrufe werden nie automatisch wiederholt, auch wenn der Client Wiederholungen für POST erlaubt; das gilt auch für PUT und DELETE, die etwas anlegen oder nicht wiederholbar sind. Sammeländerungen in Lohn und Buchhaltung antworten je Satz; das SDK gibt die Antwort zurück, statt bei einzelnen Fehlern zu werfen. Bei Monats- und Kalendersätzen liefert `createBatchWithResult()` die `BatchResponse` auch beim Anlegen.

### Entities: nachsichtig lesen, streng senden

- **Lesen:** Fehlt ein Feld, ist es `null` oder passt sein Wert nicht (ein neuer Enum-Wert, Text statt Zahl), bleibt nur dieses Feld leer, und das Log nennt es. Die übrige Antwort oder Liste bleibt lesbar.
- **Senden:** Hat eine Entity einen Wert nicht übernommen, kennt sie ein Feld nicht (Tippfehler) oder verletzt ein Wert eine dokumentierte Grenze, wirft der Endpunkt eine `InvalidArgumentException` mit allen betroffenen Feldern, und es geht keine Anfrage hinaus. Vorab prüfen: `$entity->getPayloadErrors()`. Grenzen und Pflichtfelder prüft das SDK für Buchungen, Kostenbuchungen und DMS-Beträge, sonst antwortet DATEV.

```php
$record = new Record(['account_number' => 84000000, 'debit_credit_identifier' => 'X', 'ammount' => 10]);
$record->getPayloadErrors();
// ['ammount' => 'unbekanntes Feld', 'debit_credit_identifier' => "kein Wert von DebitCredit: 'X'"]
```

- **Datum:** Gelesen werden `JJJJ-MM`, `JJJJ-MM-TT`, `JJJJ-MM-TTThh:mm:ss` mit oder ohne Zeitzone, `TT.MM.JJJJ` und `DateTimeInterface`. Ein leerer Text ist kein Datum, relative Angaben (`tomorrow`) sind ein Fehler. Ohne Zeitzone gilt die deutsche Ortszeit, unabhängig von der Zeitzone der Anwendung.
- **GUIDs** stehen in Kleinbuchstaben in der Entity; wer sie mit Rohdaten vergleicht, vergleicht ohne Groß- und Kleinschreibung.
- **Dateinamen** in `BinaryDocument` kommen vom Server. Das SDK entfernt Pfade und Steuerzeichen; Endung und Inhalt prüft die Anwendung.
- **Log:** Das Debug-Log nennt von Anfragekörpern nur Feldnamen und Größe, keine Inhalte.

### Beispiel: Echo-Test (Verbindung prüfen)

```php
use APIToolkit\API\Authentication\BasicAuthentication;
use Datev\API\Desktop\Client;
use Datev\API\Desktop\Endpoints\Diagnostics\EchoEndpoint;

$client = new Client(new BasicAuthentication('user', 'password'));
$echoEndpoint = new EchoEndpoint($client);

$response = $echoEndpoint->get();
```

## 🏗️ Projektstruktur

```text
src/
├── API/
│   ├── Online/
│   │   ├── Client.php              # Online-Client je Dienst (OAuth2 oder ApiKey)
│   │   ├── OnlineService.php       # 25 Dienste: Host, Basispfad, Header
│   │   ├── Endpoints/              # ein Ordner je Dienst
│   │   └── Support/                # JobPoller, JobLocation, Paging
│   └── Desktop/
│       ├── Client.php              # API Client (unterstützt alle Auth-Typen)
│       └── Endpoints/
│           ├── Accounting/         # 34 Endpoints (accounting/v1)
│           ├── ClientMasterData/   # 19 Endpoints (master-data/v1)
│           ├── Diagnostics/        # 2 Endpoints (Echo & Domains)
│           ├── DocumentManagement/ # 11 Endpoints (dms/v2)
│           ├── IdentityAndAccessManagement/  # 5 Endpoints (SCIM)
│           ├── Law/                # 15 Endpoints (law/v1)
│           ├── OrderManagement/    # 21 Endpoints
│           ├── Payroll/            # 32 Endpoints (hr/v3)
│           └── PublicSector/       # 12 Endpoints (public-sector/v1)
├── Contracts/
│   ├── Abstracts/                  # Basis-Klassen
│   └── Interfaces/                 # Interface-Definitionen
├── Entities/                       # Domain-Entities
└── Enums/                          # Enumerations (20+ Typen)
```

## 🔌 API-Endpunkte

Jede Operation der Desktop-Spezifikationen hat eine Methode, auch Anlegen, Ändern, Löschen und Sammeländerungen. Die Tabellen nennen die wichtigsten Endpoints.

### Accounting (`accounting/v1`)

Buchungssätze, Kostenstellen, Konten, Kreditoren, Debitoren und mehr.

| Endpoint                                 | Beschreibung                                        |
| ---------------------------------------- | --------------------------------------------------- |
| `ClientsEndpoint`                        | Mandantenverwaltung                                 |
| `AccountingRecordsEndpoint`              | Buchungssätze                                       |
| `AccountingSequencesEndpoint`            | Buchungsstapel                                      |
| `GeneralLedgerAccountsEndpoint`          | Sachkonten                                          |
| `CreditorsEndpoint` / `DebitorsEndpoint` | Kreditoren & Debitoren                              |
| `CostCentersEndpoint`                    | Kostenstellen                                       |
| `FiscalYearsEndpoint`                    | Wirtschaftsjahre                                    |
| `TermsOfPaymentEndpoint`                 | Zahlungsbedingungen                                 |
| `PostingProposal*Endpoint`               | Buchungsvorschläge (Kasse, Ein-/Ausgangsrechnungen) |
| ... und 24 weitere                       |                                                     |

### Client Master Data (`master-data/v1`)

Mandantenstammdaten, Adressaten und Finanzämter.

| Endpoint                   | Beschreibung         |
| -------------------------- | -------------------- |
| `ClientsEndpoint`          | Mandantenstammdaten  |
| `AddresseesEndpoint`       | Adressatenverwaltung |
| `TaxAuthoritiesEndpoint`   | Finanzämter          |
| `BanksEndpoint`            | Bankverbindungen     |
| `LegalFormsEndpoint`       | Rechtsformen         |
| `ClientCategoriesEndpoint` | Mandantenkategorien  |
| `RelationshipsEndpoint`    | Beziehungen          |
| ... und 12 weitere         |                      |

### Payroll / HR (`hr/v3`)

Lohn- und Gehaltsabrechnung. **Hinweis:** Alle HR-Endpoints erfordern ein `reference-date`.

| Endpoint                      | Beschreibung          |
| ----------------------------- | --------------------- |
| `EmployeesEndpoint`           | Mitarbeiterverwaltung |
| `SalariesEndpoint`            | Gehälter              |
| `SocialInsuranceEndpoint`     | Sozialversicherung    |
| `TaxationEndpoint`            | Besteuerung           |
| `WorkingHoursEndpoint`        | Arbeitszeiten         |
| `VacationEntitlementEndpoint` | Urlaubsansprüche      |
| `GrossPaymentsEndpoint`       | Bruttobezüge          |
| ... und 25 weitere            |                       |

### Document Management (`dms/v2`)

Dokumentenverwaltung und Archivierung.

| Endpoint                 | Beschreibung                                                                                   |
| ------------------------ | ---------------------------------------------------------------------------------------------- |
| `DocumentsEndpoint`      | Dokumentverwaltung                                                                             |
| `DocumentFilesEndpoint`  | Dateien zu Dokumenten                                                                          |
| `DocumentStatesEndpoint` | Dokumentstatus                                                                                 |
| `DomainsEndpoint`        | Mandantenbereiche                                                                              |
| `StructureItemsEndpoint` | Strukturelemente (Dateien) eines Dokuments, mit `document_file_id` für `DocumentFilesEndpoint` |
| `SecureAreasEndpoint`    | Sicherheitsbereiche                                                                            |
| ... und 5 weitere        |                                                                                                |

### Order Management

Auftragsverwaltung mit Gebührenplanung.

| Endpoint                  | Beschreibung      |
| ------------------------- | ----------------- |
| `OrdersEndpoint`          | Aufträge          |
| `InvoicesEndpoint`        | Rechnungen        |
| `FeePlansEndpoint`        | Gebührenpläne     |
| `ChargeRatesEndpoint`     | Verrechnungssätze |
| `CostItemsEndpoint`       | Kostenträger      |
| `ExpensePostingsEndpoint` | Auslagenbuchungen |
| ... und 15 weitere        |                   |

### Law (`law/v1`)

Aktenverwaltung für Rechtsanwälte und Notare.

| Endpoint                | Beschreibung      |
| ----------------------- | ----------------- |
| `FilesEndpoint`         | Akten             |
| `ExpensesEndpoint`      | Auslagen          |
| `FeeVersionsEndpoint`   | Gebührenversionen |
| `CausesEndpoint`        | Fallursachen      |
| `PartyRolesEndpoint`    | Parteirollen      |
| `SecurityZonesEndpoint` | Sicherheitszonen  |
| ... und 9 weitere       |                   |

### Public Sector (`public-sector/v1`)

Kommunalverwaltung und öffentlicher Sektor.

| Endpoint                | Beschreibung     |
| ----------------------- | ---------------- |
| `CitizensEndpoint`      | Bürgerverwaltung |
| `MetersEndpoint`        | Zählerverwaltung |
| `MeterReadingsEndpoint` | Zählerablesungen |
| `NotificationsEndpoint` | Bescheide        |
| `DuesEndpoint`          | Gebühren         |
| `ConsumptionsEndpoint`  | Verbrauchsdaten  |
| ... und 6 weitere       |                  |

### Identity & Access Management (SCIM)

Benutzer- und Gruppenverwaltung nach SCIM-Standard.

| Endpoint                        | Beschreibung           |
| ------------------------------- | ---------------------- |
| `UsersEndpoint`                 | Benutzerverwaltung     |
| `GroupsEndpoint`                | Gruppenverwaltung      |
| `SchemasEndpoint`               | SCIM-Schemas           |
| `ResourceTypesEndpoint`         | Ressourcentypen        |
| `ServiceProviderConfigEndpoint` | Provider-Konfiguration |

### Diagnostics

Verbindungstests und Systemdiagnose.

| Endpoint          | Beschreibung       |
| ----------------- | ------------------ |
| `EchoEndpoint`    | Verbindungstest    |
| `DomainsEndpoint` | Verfügbare Domains |

## ☁️ DATEV Online-APIs (Cloud)

Neben der lokalen Desktop API deckt das SDK alle 25 Online-Dienste des DATEV Developer Portals vollständig ab (`src/API/Online/`). Jeder Dienst hat einen eigenen Host (`https://<service>.api.datev.de/platform[-sandbox]/vN`); die Dienstfakten (Host, Basispfad, Header-Schreibweise) kapselt das Enum `Datev\API\Online\OnlineService`.

### Client und Authentifizierung

Die Authentifizierung erfolgt per OAuth2-Bearer-Token plus `X-DATEV-Client-Id`-Header. Die Token-Beschaffung (Authorization Code Flow über login.datev.de) ist Sache des Aufrufers — das php-api-toolkit liefert dafür `OAuth2AuthorizationCodeGrant` und `OAuth2BearerAuthentication`.

```php
use APIToolkit\API\Authentication\BearerAuthentication;
use Datev\API\Online\{Client, OnlineService};

$client = new Client(
    OnlineService::AccountingClients,
    new BearerAuthentication($accessToken),
    'meine-datev-client-id',   // X-DATEV-Client-Id
    sandbox: true               // /platform-sandbox statt /platform
);

// ApiKey-only-Dienste (Kassenarchiv, Health-Endpunkte):
$cashClient = Client::forApiKey(OnlineService::CashRegister, $clientId, $clientSecret);
```

### Beispiel: Mandanten und Belegtransfer

```php
use Datev\API\Online\Endpoints\AccountingClients\ClientsEndpoint;
use Datev\API\Online\Endpoints\AccountingDocuments\DocumentsEndpoint;

// Mandantenliste inkl. freigeschalteter Datenservices (OData-Paging)
$clients = (new ClientsEndpoint($client))->searchPage(['top' => 100]);
echo $clients->getTotalItems();

// Beleg hochladen (Belegbilderservice, multipart)
$documents = new DocumentsEndpoint($documentsClient, '29098-55003');
$document = $documents->upload(
    file_get_contents('rechnung.pdf'),
    'rechnung.pdf',
    ['document_type' => 'Rechnungseingang', 'note' => 'Juli 2026']
);
```

### Beispiel: EXTF-Import mit Job-Polling

```php
use Datev\API\Online\Endpoints\AccountingExtfFiles\ExtfFilesEndpoint;
use Datev\Enums\Online\ExtfJobResult;

$extf = new ExtfFilesEndpoint($extfClient, '29098-100');   // Verbundnummer
$jobLocation = $extf->import($extfContent, 'EXTF_Buchungsstapel.csv');
$job = $extf->waitForImport($jobLocation);                  // pollt bis succeeded/failed

if ($job?->getResult() === ExtfJobResult::Failed) {
    echo $job->getValidationDetails()?->getDetail();
}
```

### Beispiel: E-Rechnungseingang (smarttransfer)

```php
use Datev\API\Online\Endpoints\SmartTransferInbound\{DocumentsEndpoint, InboxEndpoint};
use Datev\Entities\Online\SmartTransfer\ODataQuery;

$client = Client::forApiKey(OnlineService::SmartTransferInbound, $clientId, $clientSecret);
$inbox = new InboxEndpoint($client, $traffiqxApiKey);      // X-API-Key, im Log geschwärzt

$ids = $inbox->getWaitingDocumentIds();
$file = (new DocumentsEndpoint($client, $traffiqxApiKey))->download($ids[0]);   // BinaryDocument (PDF) oder Dokumentdaten
$inbox->commitDownload($ids);

$documents = $inbox->search(new ODataQuery(filter: 'id gt 445566', orderBy: 'id desc', top: 50));
```

### Online-Dienste im Überblick

| Dienst (`OnlineService::…`)          | Endpoints                 | Besonderheiten                                       |
| ------------------------------------ | ------------------------- | ---------------------------------------------------- |
| `AccountingClients`                  | Mandanten + Datenservices | OData `top/skip/filter`, `Link`/`Total-Items`-Paging |
| `AccountingDocuments`                | Belegbilderservice        | Multipart-Uploads, stapled Documents                 |
| `AccountingDxsoJobs`                 | DXSO-Datentransfer        | create → addFile → finalize → Status/Protokoll       |
| `AccountingExtfFiles`                | EXTF-Import               | octet-stream + `Filename`-Header, 202 + Location     |
| `AccountingDataExchange`             | Buchungsdatenservice      | ndjson-Antworten, Header-Paging, Export-Jobs, offene Posten als Job |
| `AccountingFileImport`               | Datei-Import Buchhaltung  | 303 + Location als `JobLocation`, Importprotokolle   |
| `CashRegister`                       | Kassenarchiv              | Tenant-Adressierung, ApiKey-only                     |
| `HrExchange`                         | Lohn-Datenaustausch       | Alle Writes 202-async, Lese-Jobs, RestHooks          |
| `HrExports`                          | Lohn-Auswertungsdaten     | Zeitraumfilter, Monatslisten über `…List()`, Lohn-Buchungssätze |
| `HrFiles`                            | Lohn-Importdateien        | Multipart ≤3 MB, Job-Status                          |
| `HrPayrollReports`                   | Auswertungs-PDFs          | PDF/ZIP-Download via Accept-Negotiation              |
| `HrEau`                              | eAU-Anfragen              | Verbundnummer + Personalnummer                       |
| `HrEauSandbox`                       | eAU-Sandbox               | eigener Basispfad, nutzt die Endpoints von `HrEau`   |
| `HrDocuments`                        | Personalakte-Dokumente    | Duale Adressierung (GUID/Verbundnummer)              |
| `MasterClients`                      | Mandantenstammdaten       | ETag (304 ergibt `null`), Cursor-Paging, `Total-Count` |
| `MyTaxIncomeTaxDocuments`            | Belege Einkommensteuer    | `Accept-Language` Pflicht, Ordner und Steuerjahre    |
| `PropertyTaxFiles`                   | Grundsteuer-Dateien       | Upload mit 202, Sandbox unter `/datev-sandbox`       |
| `TraffiqxInvoice`                    | E-Rechnungen (traffiqx)   | `X-App-Display-Name` Pflicht, Ausgang als ZIP oder Status |
| `SmartTransferInbound`, `SmartTransferOutbound` | E-Rechnungsein- und -ausgang | `X-API-Key`, OData-Abfragen, Multipart, Workflow (Eingang) |
| `MasterClientsHealth`, `MyTaxHealth`, `HrDocumentsHealth`, `HrExchangeHealth`, `HrFilesHealth` | Healthchecks | ApiKey-only |

Die Abdeckung je Dienst zeigt `php tools/OpenApiCoverageAnalyzer.php --type=Online`.

## 🧪 Tests

### Test-Konfiguration

1. Kopieren Sie `.samples/config.json.sample` nach `tests/.samples/config.json`
2. Tragen Sie Ihre DATEV-Zugangsdaten ein:

```json
{
    "DATEV-DESKTOP-API": [
        {
            "key": "resourceurl",
            "value": "https://127.0.0.1:58452"
        },
        {
            "key": "user",
            "value": "IhrBenutzer"
        },
        {
            "key": "password",
            "value": "IhrPasswort"
        },
        {
            "key": "ca_bundle",
            "value": "/etc/ssl/datev-desktop.pem"
        }
    ]
}
```

### Tests ausführen

```bash
composer test
# oder
vendor/bin/phpunit

# Endpoint-Tests im Mock-Modus (ohne DATEV-Installation, inkl. aller Online-Dienste):
DATEV_SKIP_API_TESTS=0 DATEV_FORCE_MOCK=1 vendor/bin/phpunit
```

Diese Offline-Prüfungen laufen immer mit und vergleichen das SDK mit den OpenAPI-Dateien unter `docs/OpenAPI/Desktop` und `docs/OpenAPI/Online`:

- `tests/API/OpenApiPathTest.php` ruft jede öffentliche Methode der Endpunkte auf und prüft beide Richtungen:
    - Jeder gebaute Pfad steht in der Spec, bei Desktop mit dem deklarierten `endpointSuffix`. Methoden ohne Gegenstück in der Spec sind `@deprecated` und stehen mit Grund in einer Ausnahmeliste.
    - Jede Operation der Spec wird erreicht. Was nach einem Spec-Update noch fehlt, steht in `tests/API/baselines/missing-operations.php`; die Liste darf nur schrumpfen und ist derzeit leer.
    - Jeder POST sagt ausdrücklich, ob das Toolkit ihn wiederholen darf.
- `tests/API/OpenApiResponseTest.php` liest für jede GET-Operation ein aus dem Antwortschema erzeugtes Beispiel mit der zurückgegebenen Entität ein und verlangt jedes Feld zurück, auch in verschachtelten Objekten und Listen. Außerdem müssen die Feldtypen zur Spec passen und Enums alle Spec-Werte kennen.
- `tests/API/OpenApiWriteResponseTest.php` antwortet jedem Schreibweg mit jedem Erfolgscode seiner Spec und verlangt, dass er nicht wirft.
- `tests/Entities/OpenApiEntityContractTest.php` hydriert jede Entity leer, mit `null` und mit unbrauchbaren Werten und ruft alle Getter auf. Dazu kommen Regeln gegen die Spec: Pflichtfelder, Datumsformate, IDs, Grenzen, ein Getter je Feld, `@deprecated` an Feldern ohne Gegenstück.
- `tests/Entities/OpenApiSchemaCoverageTest.php` prüft Schemas, die über keine GET-Operation erreichbar sind (Anfrage-Bodies, eingebettete Objekte), Feld für Feld.

JSON-Schlüssel, die kein PHP-Bezeichner sind (`$ref`, die SCIM-Erweiterungen `urn:ietf:params:scim:…`, im Auftragswesen `time_costs (sales_value)` und Geschwister), nennt die Entität in `apiKeyAliases()` (Haken der Toolkit-Basis `NamedEntity`) mit einem Property-Namen. Gelesen und geschrieben wird unter dem API-Schlüssel.

> **Hinweis:** Die Endpoint-Tests erfordern standardmäßig eine laufende DATEV-Installation und sind daher deaktiviert (`DATEV_SKIP_API_TESTS=1` in `phpunit.xml.dist`). Im Mock-Modus werden die Antworten aus den OpenAPI-Spezifikationen in `docs/OpenAPI/` generiert.
>
> **Online-Live-Tests:** Mit `DATEV_ONLINE_LIVE=1` und dem Abschnitt `DATEV-ONLINE-API` in `.samples/config.json` (Sandbox-Bearer-Token + DATEV-Client-Id) laufen die Online-Endpoint-Tests gegen die DATEV-Sandbox statt gegen Mocks.

## 📖 Abhängigkeiten

- [php-api-toolkit](https://github.com/daniel-jorg-schuppelius/php-api-toolkit) (^2.14) - Basis-Klassen für Clients, Endpoints und Entities, Query-Kodierung nach OpenAPI
- [php-common-toolkit](https://github.com/DSchuppelius/php-common-toolkit) (^2.14) - Wertobjekte (`Money`), Helfer für Zahlen und Daten
- [GuzzleHttp](https://github.com/guzzle/guzzle) - HTTP Client
- [PSR-3 Logger](https://www.php-fig.org/psr/psr-3/) - Logging-Interface

## 🔧 Tools

Der **OpenAPI Coverage Analyzer** zählt je Domäne, wie viele Operationen der Spezifikationen das SDK aufruft. Er nutzt dieselbe Zählung wie `OpenApiPathTest`:

```bash
php tools/OpenApiCoverageAnalyzer.php            # Desktop und Online
php tools/OpenApiCoverageAnalyzer.php --missing  # fehlende Operationen auflisten
```

Dokumentation: [docs/OpenApiCoverageAnalyzer.md](docs/OpenApiCoverageAnalyzer.md)

## 📄 Lizenz

Dieses Projekt ist unter der [MIT-Lizenz](LICENSE) lizenziert.

## 💖 Unterstützung

Wenn Ihnen dieses Projekt gefällt und es Ihnen bei Ihrer Arbeit hilft, würde ich mich sehr über eine Spende freuen!

[![GitHub Sponsors](https://img.shields.io/badge/Sponsor-GitHub-ea4aaa?logo=github)](https://github.com/sponsors/Daniel-Jorg-Schuppelius)
[![PayPal](https://img.shields.io/badge/Spenden-PayPal-blue?logo=paypal)](https://www.paypal.com/donate/?hosted_button_id=X43UQQVDKL76Y)

## 👤 Autor

**Daniel Jörg Schuppelius**

- Website: [schuppelius.org](https://schuppelius.org)
- E-Mail: info@schuppelius.org
