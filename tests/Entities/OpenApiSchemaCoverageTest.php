<?php
/*
 * Created on   : Wed Nov 11 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiSchemaCoverageTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use DateTimeImmutable;
use DateTimeZone;
use Datev\Entities\Accounting\AccountPostings\AccountPosting;
use Datev\Entities\Accounting\AccountsPayable\AccountPayable;
use Datev\Entities\Accounting\AccountsReceivable\AccountReceivable;
use Datev\Entities\Accounting\BatchResponses\BatchResponseMessage;
use Datev\Entities\Accounting\CostAccountingRecords\CostAccountingRecord;
use Datev\Entities\Accounting\CostCenterProperties\CostCenterProperty;
use Datev\Entities\Accounting\CostCenters\CostCenter as AccountingCostCenter;
use Datev\Entities\Accounting\CostSequences\CostSequence;
use Datev\Entities\Accounting\Creditors\Creditor;
use Datev\Entities\Accounting\Debitors\Debitor;
use Datev\Entities\Accounting\OpenItems\OpenItem;
use Datev\Entities\Accounting\RecordReads\RecordRead;
use Datev\Entities\Accounting\Records\Record;
use Datev\Entities\Accounting\Stocktakings\StocktakingRecord;
use Datev\Entities\Accounting\TermsOfPayment\TermOfPayment;
use Datev\Entities\Accounting\VariousAddresses\VariousAddress;
use Datev\Entities\ClientMasterData\Addressees\Addressee;
use Datev\Entities\ClientMasterData\ClientCategories\ClientCategory;
use Datev\Entities\ClientMasterData\ClientCategoryTypes\ClientCategoryType;
use Datev\Entities\ClientMasterData\ClientGroups\ClientGroup;
use Datev\Entities\ClientMasterData\ClientGroupTypes\ClientGroupType;
use Datev\Entities\ClientMasterData\Clients\Client as MasterDataClient;
use Datev\Entities\ClientMasterData\Employees\Employee as MasterDataEmployee;
use Datev\Entities\ClientMasterData\Responsibilities\Responsibility;
use Datev\Entities\DocumentManagement\Documents\States\DocumentState;
use Datev\Entities\DocumentManagement\Documents\Updates\DocumentUpdate;
use Datev\Entities\DocumentManagement\IndividualReferences\IndividualReference;
use Datev\Entities\DocumentManagement\StructureItems\StructureItem;
use Datev\Entities\DocumentManagement\StructureItems\Updates\StructureItemUpdate;
use Datev\Entities\IdentityAndAccessManagement\Groups\Group;
use Datev\Entities\IdentityAndAccessManagement\Users\User;
use Datev\Entities\Online\HrEau\EauRequests\EauRequest;
use Datev\Entities\Online\HrExchange\Absences\{AbsenceLodas, AbsenceLug};
use Datev\Entities\Online\HrExchange\Employees\{Employee as HrExchangeEmployee, EmploymentPeriod as HrExchangeEmploymentPeriod, GrossPayment as HrExchangeGrossPayment, HourlyWage as HrExchangeHourlyWage};
use Datev\Entities\Online\HrExchange\Jobs\Resource as HrExchangeJobResource;
use Datev\Entities\Online\HrExchange\MonthRecords\MonthRecord as HrExchangeMonthRecord;
use Datev\Entities\Online\HrExchange\RestHooks\RestHook;
use Datev\Entities\Online\MasterClients\Apps\AppUpdate;
use Datev\Entities\Online\MasterClients\MasterClients\MasterClientSearch;
use Datev\Entities\Online\SmartTransfer\Serbia\SerbiaAction;
use Datev\Entities\Online\SmartTransferInbound\Workflow\WorkflowTransition;
use Datev\Entities\Payroll\Accounts\Account;
use Datev\Entities\Payroll\Activities\Activity;
use Datev\Entities\Payroll\Addresses\Address;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\CalendarRecords\CalendarRecord;
use Datev\Entities\Payroll\CostCenters\CostCenter;
use Datev\Entities\Payroll\CostUnits\CostUnit;
use Datev\Entities\Payroll\Data\Personal\PersonalDatum;
use Datev\Entities\Payroll\Disabilities\Disability;
use Datev\Entities\Payroll\Employees\Employee;
use Datev\Entities\Payroll\EmploymentPeriods\EmploymentPeriod;
use Datev\Entities\Payroll\GrossPayments\GrossPayment;
use Datev\Entities\Payroll\HourlyWages\HourlyWage;
use Datev\Entities\Payroll\Insurances\Private\PrivateInsurance;
use Datev\Entities\Payroll\Insurances\Social\SocialInsurance;
use Datev\Entities\Payroll\Insurances\Voluntary\VoluntaryInsurance;
use Datev\Entities\Payroll\MonthlyRecords\MonthlyRecord;
use Datev\Entities\Payroll\Taxations\Taxation;
use Datev\Entities\Payroll\Taxations\TaxCards\TaxCard;
use Datev\Entities\Payroll\VacationEntitlements\VacationEntitlement;
use Datev\Entities\Payroll\VocationalTrainings\VocationalTraining;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;
use Tests\Support\OpenApiSpecs;
use Throwable;

/**
 * Baut aus einem Schema der OpenAPI-Datei ein Beispielobjekt, liest es mit der
 * Entität ein und verlangt, dass jedes Feld unverändert aus toArray() zurückkommt.
 * Fängt verworfene Felder, falsch geschriebene Feldnamen und verschachtelt
 * ausgegebene IDs.
 */
final class OpenApiSchemaCoverageTest extends TestCase {
    /**
     * @return array<string, array{0: string, 1: string, 2: class-string<NamedEntityInterface>}>
     */
    public static function schemas(): array {
        return [
            'accounts-receivable' => ['Accounting', 'schema_accounts-receivable', AccountReceivable::class],
            'accounts-payable' => ['Accounting', 'schema_accounts-payable', AccountPayable::class],
            'open-item' => ['Accounting', 'schema_datev.open-item', OpenItem::class],
            'account-postings' => ['Accounting', 'schema_account-postings', AccountPosting::class],
            'accounting-record' => ['Accounting', 'schema_datev.accounting-record', Record::class],
            'accounting-record-read' => ['Accounting', 'schema_accounting-record-read', RecordRead::class],
            'debitor' => ['Accounting', 'schema_debitor', Debitor::class],
            'creditor' => ['Accounting', 'schema_creditor', Creditor::class],
            'term-of-payment' => ['Accounting', 'schema_term-of-payment', TermOfPayment::class],
            'stocktaking-record' => ['Accounting', 'schema_stocktaking_record', StocktakingRecord::class],
            'cost-center' => ['Accounting', 'schema_cost-center', AccountingCostCenter::class],
            'cost-center-properties' => ['Accounting', 'schema_cost-center-properties', CostCenterProperty::class],
            'cost-sequence' => ['Accounting', 'schema_cost-sequence', CostSequence::class],
            'cost-accounting-record' => ['Accounting', 'schema_cost-accounting-record', CostAccountingRecord::class],
            'various-address' => ['Accounting', 'schema_various_address', VariousAddress::class],
            'accounting-batch-response' => ['Accounting', 'schema_batch-response-message', BatchResponseMessage::class],
            'master-data-client' => ['ClientMasterData', 'Client', MasterDataClient::class],
            'master-data-responsibility' => ['ClientMasterData', 'Responsibility', Responsibility::class],
            'master-data-client-category' => ['ClientMasterData', 'ClientCategory', ClientCategory::class],
            'master-data-client-group' => ['ClientMasterData', 'ClientGroup', ClientGroup::class],
            'master-data-addressee' => ['ClientMasterData', 'Addressee', Addressee::class],
            'master-data-employee' => ['ClientMasterData', 'Employee', MasterDataEmployee::class],
            'master-data-client-category-type' => ['ClientMasterData', 'ClientCategoryType', ClientCategoryType::class],
            'master-data-client-group-type' => ['ClientMasterData', 'ClientGroupType', ClientGroupType::class],
            'document-update' => ['DocumentManagement', 'DocumentUpdate', DocumentUpdate::class],
            'structure-item' => ['DocumentManagement', 'StructureItem', StructureItem::class],
            'structure-item-update' => ['DocumentManagement', 'StructureItemUpdate', StructureItemUpdate::class],
            'document-state' => ['DocumentManagement', 'State', DocumentState::class],
            'individual-reference' => ['DocumentManagement', 'IndividualReference', IndividualReference::class],
            'scim-user-request' => ['IdentityAndAccessManagement', 'scim_datev_user_request', User::class],
            'scim-user-put' => ['IdentityAndAccessManagement', 'scim_datev_user_put', User::class],
            'scim-group-request' => ['IdentityAndAccessManagement', 'scim_datev_group_request', Group::class],
            'scim-group-put' => ['IdentityAndAccessManagement', 'scim_datev_group_put', Group::class],
            'hr-exchange-absence-lug' => ['HrExchange', 'AbsenceLug', AbsenceLug::class],
            'hr-exchange-absence-lodas' => ['HrExchange', 'AbsenceLodas', AbsenceLodas::class],
            'hr-exchange-employee' => ['HrExchange', 'Employee', HrExchangeEmployee::class],
            'hr-exchange-employment-period' => ['HrExchange', 'EmploymentPeriod', HrExchangeEmploymentPeriod::class],
            'hr-exchange-gross-payment' => ['HrExchange', 'GrossPayment', HrExchangeGrossPayment::class],
            'hr-exchange-hourly-wage' => ['HrExchange', 'HourlyWage', HrExchangeHourlyWage::class],
            'hr-exchange-job-resource' => ['HrExchange', 'Resource', HrExchangeJobResource::class],
            'hr-exchange-month-record' => ['HrExchange', 'MonthRecord', HrExchangeMonthRecord::class],
            'hr-exchange-rest-hook' => ['HrExchange', 'RestHook', RestHook::class],
            'hr-eau-request' => ['HrEau', 'EauRequest', EauRequest::class],
            'master-clients-app-update' => ['MasterClients', 'App.Update', AppUpdate::class],
            'master-clients-search' => ['MasterClients', 'Search', MasterClientSearch::class],
            'smarttransfer-inbound-serbia-action' => ['SmartTransferInbound', 'SerbiaActionModel', SerbiaAction::class],
            'smarttransfer-inbound-workflow-transition' => ['SmartTransferInbound', 'WorkflowTransition', WorkflowTransition::class],
            'smarttransfer-outbound-serbia-action' => ['SmartTransferOutbound', 'SerbiaActionModel', SerbiaAction::class],
            'payroll-employee' => ['Payroll', 'Employee', Employee::class],
            'payroll-account' => ['Payroll', 'Account', Account::class],
            'payroll-activity' => ['Payroll', 'Activity', Activity::class],
            'payroll-address' => ['Payroll', 'Address', Address::class],
            'payroll-calendar-record' => ['Payroll', 'Calendar-record', CalendarRecord::class],
            'payroll-calendar-record-without-id' => ['Payroll', 'Calendar-record-without-id', CalendarRecord::class],
            'payroll-cost-center' => ['Payroll', 'Cost-center', CostCenter::class],
            'payroll-cost-unit' => ['Payroll', 'Cost-unit', CostUnit::class],
            'payroll-disability' => ['Payroll', 'Disability', Disability::class],
            'payroll-employment-period' => ['Payroll', 'Employment-period', EmploymentPeriod::class],
            'payroll-employment-period-without-id' => ['Payroll', 'Employment-period-without-id', EmploymentPeriod::class],
            'payroll-gross-payment' => ['Payroll', 'Gross-payment', GrossPayment::class],
            'payroll-gross-payment-without-id' => ['Payroll', 'Gross-payment-without-id', GrossPayment::class],
            'payroll-hourly-wage' => ['Payroll', 'Hourly-wage', HourlyWage::class],
            'payroll-month-record' => ['Payroll', 'Month-record', MonthlyRecord::class],
            'payroll-month-record-without-id' => ['Payroll', 'Month-record-without-id', MonthlyRecord::class],
            'payroll-personal-data' => ['Payroll', 'Personal-data', PersonalDatum::class],
            'payroll-private-insurance' => ['Payroll', 'Private-insurance', PrivateInsurance::class],
            'payroll-social-insurance' => ['Payroll', 'Social-insurance', SocialInsurance::class],
            'payroll-taxation' => ['Payroll', 'Taxation', Taxation::class],
            'payroll-tax-card' => ['Payroll', 'Tax-card', TaxCard::class],
            'payroll-vacation-entitlement' => ['Payroll', 'Vacation-entitlement', VacationEntitlement::class],
            'payroll-vocational-training' => ['Payroll', 'Vocational-training', VocationalTraining::class],
            'payroll-vocational-training-without-id' => ['Payroll', 'Vocational-training-without-id', VocationalTraining::class],
            'payroll-voluntary-insurance' => ['Payroll', 'Voluntary-insurance', VoluntaryInsurance::class],
            'payroll-batch-response' => ['Payroll', 'Batch-Response', BatchResponse::class],
        ];
    }

    /**
     * @param class-string<NamedEntityInterface> $entityClass
     */
    #[DataProvider('schemas')]
    public function test_entity_keeps_every_schema_field(string $domain, string $schema, string $entityClass): void {
        $spec = OpenApiSpecs::load(OpenApiSpecs::forDomain($domain));
        $this->assertIsArray($spec);

        $prefix = isset($spec['components']) ? '#/components/schemas/' : '#/definitions/';
        $example = $this->example($spec, ['$ref' => $prefix . $schema]);
        $this->assertIsArray($example);

        $result = $entityClass::fromJson((string) json_encode($example))->toArray();

        $missing = array_keys(array_diff_key($example, $result));
        $this->assertSame([], $missing, "{$entityClass} verwirft Felder aus {$schema}.");

        foreach ($example as $field => $expected) {
            $this->assertTrue(
                $this->same($expected, $result[$field]),
                "{$entityClass}::{$field}: erwartet " . json_encode($expected) . ', erhalten ' . json_encode($result[$field])
            );
        }
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $schema
     */
    private function example(array $spec, array $schema, int $depth = 0): mixed {
        $schema = $this->resolve($spec, $schema);
        $type = $schema['type'] ?? (isset($schema['properties']) ? 'object' : 'string');

        if (isset($schema['enum'])) {
            return $schema['enum'][0];
        }

        if ($type === 'object') {
            if ($depth > 2) {
                return new stdClass;
            }

            $object = [];
            foreach ($schema['properties'] ?? [] as $name => $property) {
                $object[$name] = $this->example($spec, $property, $depth + 1);
            }

            return $object;
        }

        if ($type === 'array') {
            return [$this->example($spec, $schema['items'] ?? [], $depth + 1)];
        }

        if (array_key_exists('example', $schema)) {
            return $schema['example'];
        }

        return match ($type) {
            'integer' => 7,
            'number' => 1.5,
            'boolean' => true,
            default => match ($schema['format'] ?? '') {
                'date-time' => '2024-01-01T00:00:00+01:00',
                'date' => '2024-01-01',
                default => 'x',
            },
        };
    }

    /**
     * @param array<string, mixed> $spec
     * @param array<string, mixed> $schema
     * @return array<string, mixed>
     */
    private function resolve(array $spec, array $schema): array {
        while (isset($schema['$ref'])) {
            $node = $spec;
            foreach (explode('/', substr($schema['$ref'], 2)) as $segment) {
                $node = $node[$segment];
            }
            $schema = $node;
        }

        if (isset($schema['allOf'])) {
            $merged = ['type' => 'object', 'properties' => []];
            foreach ($schema['allOf'] as $part) {
                $merged['properties'] += $this->resolve($spec, $part)['properties'] ?? [];
            }

            return $merged;
        }

        // hr:exchange 1.0.33 schreibt nullbare Felder als anyOf [Typ, {enum: [null]}]: die erste Alternative mit Wert zählt.
        foreach (['anyOf', 'oneOf'] as $keyword) {
            foreach ($schema[$keyword] ?? [] as $alternative) {
                $alternative = $this->resolve($spec, $alternative);
                if (($alternative['enum'] ?? null) !== [null]) {
                    return $alternative;
                }
            }
        }

        return $schema;
    }

    private function same(mixed $expected, mixed $actual): bool {
        if (is_array($expected)) {
            return is_array($actual) && count($expected) === count($actual);
        }

        if (is_string($expected) && is_string($actual) && preg_match('/^\d{4}-\d{2}-\d{2}/', $expected) === 1) {
            try {
                // Das Toolkit gibt Zeitpunkte auf Millisekunden aus; ohne Zeitzone gilt die Ortszeit des DATEV-Systems.
                $zone = new DateTimeZone('Europe/Berlin');

                return (new DateTimeImmutable($expected, $zone))->format('Y-m-d\TH:i:s.vP') === (new DateTimeImmutable($actual, $zone))->format('Y-m-d\TH:i:s.vP');
            } catch (Throwable) {
                return false;
            }
        }

        return $expected == $actual;
    }
}
