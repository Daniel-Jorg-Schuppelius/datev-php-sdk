<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmployeeObjectsOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use APIToolkit\Contracts\Abstracts\{NamedEntity, NamedValues};
use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Entities\ID;
use DateTimeImmutable;
use Datev\API\Desktop\Endpoints\Payroll\{AccountEndpoint, ActivityEndpoint, AddressEndpoint, DisabilityEndpoint, IndividualDataEndpoint, PersonalDataEndpoint, PrivateInsuranceEndpoint, SocialInsuranceEndpoint, TaxCardEndpoint, TaxationEndpoint, VacationEntitlementEndpoint, VoluntaryInsuranceEndpoint};
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\Accounts\{Account, Accounts};
use Datev\Entities\Payroll\Activities\{Activities, Activity};
use Datev\Entities\Payroll\Addresses\{Address, Addresses};
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\Data\Individual\IndividualDatum;
use Datev\Entities\Payroll\Data\Personal\{PersonalData, PersonalDatum};
use Datev\Entities\Payroll\Disabilities\{Disabilities, Disability};
use Datev\Entities\Payroll\Insurances\Private\{PrivateInsurance, PrivateInsurances};
use Datev\Entities\Payroll\Insurances\Social\{SocialInsurance, SocialInsurances};
use Datev\Entities\Payroll\Insurances\Voluntary\{VoluntaryInsurance, VoluntaryInsurances};
use Datev\Entities\Payroll\Taxations\{Taxation, Taxations};
use Datev\Entities\Payroll\Taxations\TaxCards\{TaxCard, TaxCards};
use Datev\Entities\Payroll\VacationEntitlements\{VacationEntitlement, VacationEntitlements};
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Tests\Mocks\MockClient;

/**
 * Stammdaten, die je Mitarbeiter genau einmal existieren: Abruf und Änderung je
 * Mitarbeiter sowie Änderung mehrerer Mitarbeiter in einem PUT. Jede Operation
 * verlangt reference-date, auch die schreibenden.
 */
final class EmployeeObjectsOfflineTest extends TestCase {
    use PayrollRequestAssertions;

    private const CLIENT = '11111111-2222-4333-8444-555555555555';
    private const BASE = '/datev/api/hr/v3/clients/' . self::CLIENT;
    private const QUERY = '?reference-date=2024-03-31';

    /**
     * @return array<string, array{0: class-string<PayrollEndpointAbstract>, 1: string, 2: class-string<NamedEntity>, 3: class-string<NamedValues<NamedEntityInterface>>, 4: array<string, mixed>}>
     */
    public static function objects(): array {
        return [
            'account' => [AccountEndpoint::class, 'account', Account::class, Accounts::class, ['id' => '00001', 'iban' => 'DE02120300000000202051', 'differing_account_holder' => 'Erika Beispiel']],
            'activity' => [ActivityEndpoint::class, 'activity', Activity::class, Activities::class, ['id' => '00001', 'job_title' => 'Buchhaltung']],
            'address' => [AddressEndpoint::class, 'address', Address::class, Addresses::class, ['id' => '00001', 'street' => 'Musterweg', 'house_number' => '7', 'postal_code' => '12345', 'city' => 'Beispielstadt']],
            'disability' => [DisabilityEndpoint::class, 'disability', Disability::class, Disabilities::class, ['id' => '00001', 'valid_from' => '2024-01-01', 'degree_of_disability' => 50.0]],
            'personal-data' => [PersonalDataEndpoint::class, 'personal-data', PersonalDatum::class, PersonalData::class, ['id' => '00001', 'first_name' => 'Erika', 'surname' => 'Beispiel', 'date_of_birth' => '1990-05-17']],
            'private-insurance' => [PrivateInsuranceEndpoint::class, 'private-insurance', PrivateInsurance::class, PrivateInsurances::class, ['id' => '00001', 'is_private_health_insured' => true]],
            'social-insurance' => [SocialInsuranceEndpoint::class, 'social-insurance', SocialInsurance::class, SocialInsurances::class, ['id' => '00001', 'contribution_class_health_insurance' => '1']],
            'taxation' => [TaxationEndpoint::class, 'taxation', Taxation::class, Taxations::class, ['id' => '00001', 'requested_annual_allowance' => 1200.0]],
            'tax-card' => [TaxCardEndpoint::class, 'tax-card', TaxCard::class, TaxCards::class, ['id' => '00001', 'tax_class' => 1]],
            'vacation-entitlement' => [VacationEntitlementEndpoint::class, 'vacation-entitlement', VacationEntitlement::class, VacationEntitlements::class, ['id' => '00001', 'basic_vacation_entitlement' => 30.0]],
            'voluntary-insurance' => [VoluntaryInsuranceEndpoint::class, 'voluntary-insurance', VoluntaryInsurance::class, VoluntaryInsurances::class, ['id' => '00001', 'maximal_premium_for_voluntary_health_insurance' => '1']],
        ];
    }

    /**
     * @template T of PayrollEndpointAbstract
     * @param class-string<T> $class
     * @return T
     */
    private function endpoint(string $class, MockClient $client): PayrollEndpointAbstract {
        $endpoint = new $class($client, new NullLogger, new ClientID(self::CLIENT));
        $endpoint->setReferenceDate(new DateTimeImmutable('2024-03-31'));

        return $endpoint;
    }

    /**
     * @param class-string<PayrollEndpointAbstract> $class
     * @param class-string<NamedEntity> $entity
     * @param class-string<NamedValues<NamedEntityInterface>> $list
     * @param array<string, mixed> $data
     */
    #[DataProvider('objects')]
    public function test_get_reads_the_object_of_one_employee(string $class, string $suffix, string $entity, string $list, array $data): void {
        $client = new MockClient;
        $client->registerMockResponse('GET', self::BASE . "/employees/00001/{$suffix}", 200, $data);

        $result = $this->endpoint($class, $client)->get(new ID('00001'));

        $this->assertInstanceOf($entity, $result);
        $this->onlyRequest($client, 'GET', "/employees/00001/{$suffix}");
    }

    /**
     * @param class-string<PayrollEndpointAbstract> $class
     * @param class-string<NamedEntity> $entity
     * @param class-string<NamedValues<NamedEntityInterface>> $list
     * @param array<string, mixed> $data
     */
    #[DataProvider('objects')]
    public function test_update_puts_the_object_of_one_employee(string $class, string $suffix, string $entity, string $list, array $data): void {
        $client = new MockClient;
        $client->registerMockResponse('PUT', self::BASE . "/employees/00001/{$suffix}", 204);
        $endpoint = $this->endpoint($class, $client);
        $this->assertTrue(method_exists($endpoint, 'update'));

        $this->assertTrue($endpoint->update(new ID('00001'), new $entity($data)));

        $request = $this->onlyRequest($client, 'PUT', "/employees/00001/{$suffix}");
        $this->assertSameFields($data, $request['options']['json']);
    }

    /**
     * @param class-string<PayrollEndpointAbstract> $class
     * @param class-string<NamedEntity> $entity
     * @param class-string<NamedValues<NamedEntityInterface>> $list
     * @param array<string, mixed> $data
     */
    #[DataProvider('objects')]
    public function test_update_batch_puts_the_list_and_reports_failed_records(string $class, string $suffix, string $entity, string $list, array $data): void {
        $client = new MockClient;
        $client->registerMockResponse('PUT', self::BASE . "/{$suffix}", 200, [
            'succeeded' => [['index' => 0]],
            'failed' => [['index' => 1, 'reason' => ['error' => 'LUG0001', 'error_description' => 'Mitarbeiter gesperrt']]],
        ]);
        $endpoint = $this->endpoint($class, $client);
        $this->assertTrue(method_exists($endpoint, 'updateBatch'));

        $result = $endpoint->updateBatch(new $list([$data, ['id' => '00002']]));

        $this->assertInstanceOf(BatchResponse::class, $result);
        $failed = $result->getFailed()?->getValues()[0];
        $this->assertSame(1, $failed?->getIndex());
        $this->assertSame('LUG0001', $failed->getReason()?->getError());
        $this->assertSame(0, $result->getSucceeded()?->getValues()[0]->getIndex());

        $request = $this->onlyRequest($client, 'PUT', "/{$suffix}");
        $this->assertSameFields([$data, ['id' => '00002']], $request['options']['json']);
    }

    public function test_individual_data_are_read_per_employee(): void {
        $client = new MockClient;
        $client->registerMockResponse('GET', self::BASE . '/employees/00001/individual-data', 200, ['id' => '00001', 'long_field_name' => 'Dienstwagen', 'amount' => 120.5]);

        $result = $this->endpoint(IndividualDataEndpoint::class, $client)->get(new ID('00001'));

        $this->assertInstanceOf(IndividualDatum::class, $result);
        $this->assertSame('Dienstwagen', $result->toArray()['long_field_name']);
        $this->onlyRequest($client, 'GET', '/employees/00001/individual-data');
    }

    public function test_get_without_employee_is_rejected_before_any_request(): void {
        $client = new MockClient;

        try {
            $this->endpoint(AddressEndpoint::class, $client)->get();
            $this->fail('InvalidArgumentException erwartet.');
        } catch (InvalidArgumentException) {
            $this->assertSame([], $client->getRecordedRequests());
        }
    }
}
