<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PayrollRecordsOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use APIToolkit\Entities\ID;
use Closure;
use DateTimeImmutable;
use Datev\API\Desktop\Endpoints\Payroll\{CalendarRecordsEndpoint, CostCentersEndpoint, CostUnitsEndpoint, EmployeesEndpoint, EmploymentPeriodsEndpoint, GrossPaymentsEndpoint, HourlyWagesEndpoint, MonthRecordsEndpoint, SalariesEndpoint, VocationalTrainingsEndpoint};
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\BatchResponse\Succeeded\CreatedID;
use Datev\Entities\Payroll\CalendarRecords\{CalendarRecord, CalendarRecords};
use Datev\Entities\Payroll\CostCenters\CostCenter;
use Datev\Entities\Payroll\CostUnits\CostUnit;
use Datev\Entities\Payroll\Employees\Employee;
use Datev\Entities\Payroll\EmploymentPeriods\{EmploymentPeriod, EmploymentPeriods};
use Datev\Entities\Payroll\GrossPayments\{GrossPayment, GrossPayments};
use Datev\Entities\Payroll\HourlyWages\{HourlyWage, HourlyWages};
use Datev\Entities\Payroll\MonthlyRecords\{MonthlyRecord, MonthlyRecords};
use Datev\Entities\Payroll\Salaries\{Salaries, Salary};
use Datev\Entities\Payroll\VocationalTrainings\{VocationalTraining, VocationalTrainings};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Tests\Mocks\MockClient;

/**
 * Bewegungsdaten der Lohn-API: Listen und Einzelsätze beim Mandanten und je
 * Mitarbeiter, Anlegen ohne Wiederholung, Änderung einzeln und als Liste, Löschen.
 * Jede Operation trägt reference-date; Tage gehen als yyyy-mm-dd, Monate als yyyy-mm hinaus.
 */
final class PayrollRecordsOfflineTest extends TestCase {
    use PayrollRequestAssertions;

    private const CLIENT = '11111111-2222-4333-8444-555555555555';
    private const BASE = '/datev/api/hr/v3/clients/' . self::CLIENT;
    private const QUERY = '?reference-date=2024-03-31';

    /**
     * @template T of PayrollEndpointAbstract
     * @param class-string<T> $class
     * @return T
     */
    private static function endpoint(string $class, MockClient $client): PayrollEndpointAbstract {
        $endpoint = new $class($client, new NullLogger, new ClientID(self::CLIENT));
        $endpoint->setReferenceDate(new DateTimeImmutable('2024-03-31'));

        return $endpoint;
    }

    private static function employee(): ID {
        return new ID('00001');
    }

    /**
     * @return array<string, array{0: string, 1: mixed, 2: Closure(MockClient): mixed, 3: class-string}>
     */
    public static function reads(): array {
        $record = ['id' => '15', 'personnel_number' => '00001'];

        return [
            'CalendarRecords::searchForEmployee' => ['/employees/00001/calendar-records', [$record], static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->searchForEmployee(self::employee()), CalendarRecords::class],
            'CalendarRecords::getForEmployee' => ['/employees/00001/calendar-records/15', $record, static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), CalendarRecord::class],
            'MonthRecords::searchForEmployee' => ['/employees/00001/month-records', [$record], static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->searchForEmployee(self::employee()), MonthlyRecords::class],
            'MonthRecords::getForEmployee' => ['/employees/00001/month-records/15', $record, static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), MonthlyRecord::class],
            'EmploymentPeriods::searchForEmployee' => ['/employees/00001/employment-periods', [$record], static fn (MockClient $c): mixed => self::endpoint(EmploymentPeriodsEndpoint::class, $c)->searchForEmployee(self::employee()), EmploymentPeriods::class],
            'EmploymentPeriods::getForEmployee' => ['/employees/00001/employment-periods/15', $record, static fn (MockClient $c): mixed => self::endpoint(EmploymentPeriodsEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), EmploymentPeriod::class],
            'GrossPayments::searchForEmployee' => ['/employees/00001/gross-payments', [$record], static fn (MockClient $c): mixed => self::endpoint(GrossPaymentsEndpoint::class, $c)->searchForEmployee(self::employee()), GrossPayments::class],
            'GrossPayments::getForEmployee' => ['/employees/00001/gross-payments/15', $record, static fn (MockClient $c): mixed => self::endpoint(GrossPaymentsEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), GrossPayment::class],
            'HourlyWages::searchForEmployee' => ['/employees/00001/hourly-wages', [$record], static fn (MockClient $c): mixed => self::endpoint(HourlyWagesEndpoint::class, $c)->searchForEmployee(self::employee()), HourlyWages::class],
            'HourlyWages::getForEmployee' => ['/employees/00001/hourly-wages/15', $record, static fn (MockClient $c): mixed => self::endpoint(HourlyWagesEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), HourlyWage::class],
            'Salaries::searchForEmployee' => ['/employees/00001/salaries', [$record], static fn (MockClient $c): mixed => self::endpoint(SalariesEndpoint::class, $c)->searchForEmployee(self::employee()), Salaries::class],
            'Salaries::getForEmployee' => ['/employees/00001/salaries/15', $record, static fn (MockClient $c): mixed => self::endpoint(SalariesEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), Salary::class],
            'VocationalTrainings::searchForEmployee' => ['/employees/00001/vocational-trainings', [$record], static fn (MockClient $c): mixed => self::endpoint(VocationalTrainingsEndpoint::class, $c)->searchForEmployee(self::employee()), VocationalTrainings::class],
            'VocationalTrainings::getForEmployee' => ['/employees/00001/vocational-trainings/15', $record, static fn (MockClient $c): mixed => self::endpoint(VocationalTrainingsEndpoint::class, $c)->getForEmployee(self::employee(), new ID('15')), VocationalTraining::class],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     * @param class-string $expected
     */
    #[DataProvider('reads')]
    public function test_reads_per_employee(string $path, mixed $response, Closure $call, string $expected): void {
        $client = new MockClient;
        $client->registerMockResponse('GET', self::BASE . $path, 200, $response);

        $this->assertInstanceOf($expected, $call($client));
        $this->onlyRequest($client, 'GET', $path);
    }

    /**
     * @return array<string, array{0: mixed}>
     */
    public static function salaryResponses(): array {
        $salary = ['id' => '15', 'personnel_number' => '00002'];

        return [
            'Liste laut Spec' => [[['id' => '14', 'personnel_number' => '00001'], $salary]],
            'Einzelobjekt laut Beschreibung' => [$salary],
        ];
    }

    #[DataProvider('salaryResponses')]
    public function test_salary_read_accepts_list_and_object(mixed $response): void {
        $client = new MockClient;
        $client->registerMockResponse('GET', self::BASE . '/salaries/15', 200, $response);

        $salary = self::endpoint(SalariesEndpoint::class, $client)->get(new ID('15'));

        $this->assertInstanceOf(Salary::class, $salary);
        $this->assertSame('00002', $salary->getPersonnelNumber());
        $this->onlyRequest($client, 'GET', '/salaries/15');
    }

    /**
     * @return array<string, array{0: string, 1: int, 2: Closure(MockClient): mixed, 3: array<string, mixed>}>
     */
    public static function creates(): array {
        $calendarRecord = ['id' => '99', 'personnel_number' => '00001', 'date_of_emergence' => '2024-03-05', 'accounting_month' => '2024-03', 'hours' => 8.0];
        $monthlyRecord = ['id' => '99', 'personnel_number' => '00001', 'month_of_emergence' => '2024-03', 'value' => 12.5];
        $employmentPeriod = ['id' => '99', 'personnel_number' => '00001', 'date_of_commencement_of_employment' => '2024-04-01'];
        $grossPayment = ['id' => '99', 'personnel_number' => '00001', 'amount' => 250.0, 'reference_date' => '2024-03'];
        $vocationalTraining = ['id' => '99', 'personnel_number' => '00001', 'start' => '2024-08-01', 'expected_end' => '2027-07-31'];
        $withoutId = static fn (array $data): array => array_diff_key($data, ['id' => true]);

        return [
            'CalendarRecords::create' => ['/calendar-records', 201, static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->create(new CalendarRecord($calendarRecord)), $withoutId($calendarRecord)],
            'CalendarRecords::createForEmployee' => ['/employees/00001/calendar-records', 201, static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->createForEmployee(self::employee(), new CalendarRecord($calendarRecord)), $withoutId($calendarRecord)],
            'MonthRecords::create' => ['/month-records', 201, static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->create(new MonthlyRecord($monthlyRecord)), $withoutId($monthlyRecord)],
            // Die Spec nennt hier 200 statt 201.
            'MonthRecords::createForEmployee' => ['/employees/00001/month-records', 200, static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->createForEmployee(self::employee(), new MonthlyRecord($monthlyRecord)), $withoutId($monthlyRecord)],
            'EmploymentPeriods::createForEmployee' => ['/employees/00001/employment-periods', 201, static fn (MockClient $c): mixed => self::endpoint(EmploymentPeriodsEndpoint::class, $c)->createForEmployee(self::employee(), new EmploymentPeriod($employmentPeriod)), $withoutId($employmentPeriod)],
            'GrossPayments::createForEmployee' => ['/employees/00001/gross-payments', 201, static fn (MockClient $c): mixed => self::endpoint(GrossPaymentsEndpoint::class, $c)->createForEmployee(self::employee(), new GrossPayment($grossPayment)), $withoutId($grossPayment)],
            'VocationalTrainings::createForEmployee' => ['/employees/00001/vocational-trainings', 201, static fn (MockClient $c): mixed => self::endpoint(VocationalTrainingsEndpoint::class, $c)->createForEmployee(self::employee(), new VocationalTraining($vocationalTraining)), $withoutId($vocationalTraining)],
            // Das Schema Employee führt id (Personalnummer); sie geht mit.
            'Employees::create' => ['/employees', 201, static fn (MockClient $c): mixed => self::endpoint(EmployeesEndpoint::class, $c)->create(new Employee(['id' => '00042', 'surname' => 'Beispiel', 'first_name' => 'Max', 'date_of_commencement_of_employment' => '2024-04-01'])), ['id' => '00042', 'surname' => 'Beispiel', 'first_name' => 'Max', 'date_of_commencement_of_employment' => '2024-04-01']],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     * @param array<string, mixed> $body
     */
    #[DataProvider('creates')]
    public function test_create_posts_once_and_returns_the_new_id(string $path, int $status, Closure $call, array $body): void {
        $client = new MockClient;
        $client->registerMockResponse('POST', self::BASE . $path, $status, ['id' => '15000']);

        $created = $call($client);

        $this->assertInstanceOf(CreatedID::class, $created);
        $this->assertSame('15000', $created->toString());
        $request = $this->onlyRequest($client, 'POST', $path);
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $this->assertSameFields($body, $request['options']['json']);
    }

    /**
     * @return array<string, array{0: string, 1: Closure(MockClient): mixed, 2: array<string, mixed>}>
     */
    public static function updates(): array {
        $calendarRecord = ['id' => '15', 'date_of_emergence' => '2024-03-05', 'accounting_month' => '2024-03', 'days' => 1.0];
        $monthlyRecord = ['id' => '15', 'month_of_emergence' => '2024-03', 'accounting_month' => '2024-03', 'value' => 3.0];
        $employmentPeriod = ['id' => '15', 'date_of_termination_of_employment' => '2024-12-31'];
        $grossPayment = ['id' => '15', 'amount' => 99.5, 'reference_date' => '2024-03'];
        $hourlyWage = ['id' => '1', 'personnel_number' => '00001', 'amount' => 18.75];
        $vocationalTraining = ['id' => '15', 'personnel_number' => '00001', 'actual_end' => '2027-01-31'];

        return [
            'CalendarRecords::update' => ['/calendar-records/15', static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->update(new ID('15'), new CalendarRecord($calendarRecord)), $calendarRecord],
            'CalendarRecords::updateForEmployee' => ['/employees/00001/calendar-records/15', static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->updateForEmployee(self::employee(), new ID('15'), new CalendarRecord($calendarRecord)), $calendarRecord],
            'MonthRecords::update' => ['/month-records/15', static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->update(new ID('15'), new MonthlyRecord($monthlyRecord)), $monthlyRecord],
            'MonthRecords::updateForEmployee' => ['/employees/00001/month-records/15', static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->updateForEmployee(self::employee(), new ID('15'), new MonthlyRecord($monthlyRecord)), $monthlyRecord],
            'EmploymentPeriods::updateForEmployee' => ['/employees/00001/employment-periods/15', static fn (MockClient $c): mixed => self::endpoint(EmploymentPeriodsEndpoint::class, $c)->updateForEmployee(self::employee(), new ID('15'), new EmploymentPeriod($employmentPeriod)), $employmentPeriod],
            'GrossPayments::updateForEmployee' => ['/employees/00001/gross-payments/15', static fn (MockClient $c): mixed => self::endpoint(GrossPaymentsEndpoint::class, $c)->updateForEmployee(self::employee(), new ID('15'), new GrossPayment($grossPayment)), $grossPayment],
            'HourlyWages::updateForEmployee' => ['/employees/00001/hourly-wages/1', static fn (MockClient $c): mixed => self::endpoint(HourlyWagesEndpoint::class, $c)->updateForEmployee(self::employee(), new ID('1'), new HourlyWage($hourlyWage)), $hourlyWage],
            'VocationalTrainings::updateForEmployee' => ['/employees/00001/vocational-trainings/15', static fn (MockClient $c): mixed => self::endpoint(VocationalTrainingsEndpoint::class, $c)->updateForEmployee(self::employee(), new ID('15'), new VocationalTraining($vocationalTraining)), $vocationalTraining],
            'CostCenters::update' => ['/cost-centers/100', static fn (MockClient $c): mixed => self::endpoint(CostCentersEndpoint::class, $c)->update(new ID('100'), new CostCenter(['id' => '100', 'name' => 'Werkstatt'])), ['id' => '100', 'name' => 'Werkstatt']],
            'CostUnits::update' => ['/cost-units/200', static fn (MockClient $c): mixed => self::endpoint(CostUnitsEndpoint::class, $c)->update(new ID('200'), new CostUnit(['id' => '200', 'name' => 'Projekt Nord'])), ['id' => '200', 'name' => 'Projekt Nord']],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     * @param array<string, mixed> $body
     */
    #[DataProvider('updates')]
    public function test_update_puts_one_record(string $path, Closure $call, array $body): void {
        $client = new MockClient;
        $client->registerMockResponse('PUT', self::BASE . $path, 204);

        $this->assertTrue($call($client));
        $request = $this->onlyRequest($client, 'PUT', $path);
        $this->assertSameFields($body, $request['options']['json']);
    }

    /**
     * @return array<string, array{0: string, 1: Closure(MockClient): mixed, 2: list<array<string, mixed>>}>
     */
    public static function batchUpdates(): array {
        $calendarRecords = [['id' => '15', 'accounting_month' => '2024-03'], ['id' => '16', 'hours' => 4.0]];
        $monthlyRecords = [['id' => '15', 'month_of_emergence' => '2024-03'], ['id' => '16', 'value' => 1.0]];
        $grossPayments = [['id' => '15', 'reference_date' => '2024-03'], ['id' => '16', 'amount' => 10.0]];
        $hourlyWages = [['id' => '1', 'personnel_number' => '00001', 'amount' => 18.75], ['id' => '2', 'personnel_number' => '00001', 'amount' => 21.0]];

        return [
            'CalendarRecords::updateBatch' => ['/calendar-records', static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->updateBatch(new CalendarRecords($calendarRecords)), $calendarRecords],
            'CalendarRecords::updateBatchForEmployee' => ['/employees/00001/calendar-records', static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->updateBatchForEmployee(self::employee(), new CalendarRecords($calendarRecords)), $calendarRecords],
            'MonthRecords::updateBatch' => ['/month-records', static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->updateBatch(new MonthlyRecords($monthlyRecords)), $monthlyRecords],
            'MonthRecords::updateBatchForEmployee' => ['/employees/00001/month-records', static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->updateBatchForEmployee(self::employee(), new MonthlyRecords($monthlyRecords)), $monthlyRecords],
            'GrossPayments::updateBatch' => ['/gross-payments', static fn (MockClient $c): mixed => self::endpoint(GrossPaymentsEndpoint::class, $c)->updateBatch(new GrossPayments($grossPayments)), $grossPayments],
            'GrossPayments::updateBatchForEmployee' => ['/employees/00001/gross-payments', static fn (MockClient $c): mixed => self::endpoint(GrossPaymentsEndpoint::class, $c)->updateBatchForEmployee(self::employee(), new GrossPayments($grossPayments)), $grossPayments],
            'HourlyWages::updateBatch' => ['/hourly-wages', static fn (MockClient $c): mixed => self::endpoint(HourlyWagesEndpoint::class, $c)->updateBatch(new HourlyWages($hourlyWages)), $hourlyWages],
            'HourlyWages::updateBatchForEmployee' => ['/employees/00001/hourly-wages', static fn (MockClient $c): mixed => self::endpoint(HourlyWagesEndpoint::class, $c)->updateBatchForEmployee(self::employee(), new HourlyWages($hourlyWages)), $hourlyWages],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     * @param list<array<string, mixed>> $body
     */
    #[DataProvider('batchUpdates')]
    public function test_batch_update_puts_the_list_and_returns_the_result(string $path, Closure $call, array $body): void {
        $client = new MockClient;
        $client->registerMockResponse('PUT', self::BASE . $path, 200, [
            'succeeded' => [['index' => 0]],
            'failed' => [['index' => 1, 'reason' => ['error' => 'LUG0002', 'error_description' => 'Satz gesperrt']]],
        ]);

        $result = $call($client);

        $this->assertInstanceOf(BatchResponse::class, $result);
        $this->assertSame(1, $result->getFailed()?->getValues()[0]->getIndex());
        $request = $this->onlyRequest($client, 'PUT', $path);
        $this->assertSameFields($body, $request['options']['json']);
    }

    /**
     * @return array<string, array{0: string, 1: Closure(MockClient): mixed}>
     */
    public static function deletes(): array {
        return [
            'CalendarRecords::delete' => ['/calendar-records/15', static fn (MockClient $c): mixed => self::endpoint(CalendarRecordsEndpoint::class, $c)->delete(new ID('15'))],
            'MonthRecords::delete' => ['/month-records/15', static fn (MockClient $c): mixed => self::endpoint(MonthRecordsEndpoint::class, $c)->delete(new ID('15'))],
            'EmploymentPeriods::deleteForEmployee' => ['/employees/00001/employment-periods/15', static fn (MockClient $c): mixed => self::endpoint(EmploymentPeriodsEndpoint::class, $c)->deleteForEmployee(self::employee(), new ID('15'))],
            'VocationalTrainings::deleteForEmployee' => ['/employees/00001/vocational-trainings/15', static fn (MockClient $c): mixed => self::endpoint(VocationalTrainingsEndpoint::class, $c)->deleteForEmployee(self::employee(), new ID('15'))],
            'CostCenters::delete' => ['/cost-centers/100', static fn (MockClient $c): mixed => self::endpoint(CostCentersEndpoint::class, $c)->delete(new ID('100'))],
            'CostUnits::delete' => ['/cost-units/200', static fn (MockClient $c): mixed => self::endpoint(CostUnitsEndpoint::class, $c)->delete(new ID('200'))],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     */
    #[DataProvider('deletes')]
    public function test_delete_removes_one_record(string $path, Closure $call): void {
        $client = new MockClient;
        $client->registerMockResponse('DELETE', self::BASE . $path, 204);

        $this->assertTrue($call($client));
        $this->onlyRequest($client, 'DELETE', $path);
    }

    public function test_existing_batch_create_now_sends_the_reference_date(): void {
        $client = new MockClient;
        $client->registerMockResponse('POST', self::BASE . '/calendar-records/batch', 201, ['succeeded' => [['index' => 0, 'created_id' => ['id' => '15']]]]);

        $this->assertTrue(self::endpoint(CalendarRecordsEndpoint::class, $client)->createBatch(new CalendarRecords([['personnel_number' => '00001', 'accounting_month' => '2024-03']])));

        $request = $this->onlyRequest($client, 'POST', '/calendar-records/batch');
        $this->assertSame([['personnel_number' => '00001', 'accounting_month' => '2024-03']], $request['options']['json']);
    }

    /**
     * DATEV antwortet laut Spec auch dann mit 201, wenn kein Satz angelegt wurde.
     */
    public function test_batch_create_reports_failed_records(): void {
        $client = new MockClient;
        $client->registerMockResponse('POST', self::BASE . '/month-records/batch', 201, ['failed' => [['index' => 0]]]);

        $result = self::endpoint(MonthRecordsEndpoint::class, $client)->createBatchWithResult(new MonthlyRecords([['personnel_number' => '00001']]));

        $this->assertSame(1, $result?->getFailed()?->count());
        $this->assertNull($result->getSucceeded());
    }

    public function test_writes_default_to_todays_reference_date(): void {
        $client = new MockClient;
        $client->registerMockResponse('DELETE', self::BASE . '/month-records/15', 204);

        (new MonthRecordsEndpoint($client, new NullLogger, new ClientID(self::CLIENT)))->delete(new ID('15'));

        $this->assertMatchesRegularExpression('#^' . self::BASE . '/month-records/15\?reference-date=\d{4}-\d{2}-\d{2}$#', $client->getRecordedRequests()[0]['uri']);
    }
}
