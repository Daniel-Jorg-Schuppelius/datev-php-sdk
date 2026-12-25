<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EntityHydrationTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities;

use Datev\Entities\Accounting\Clients\Client as AccountingClient;
use Datev\Entities\ClientMasterData\CompanyNames\{CompanyName, CompanyNames};
use Datev\Entities\ClientMasterData\Details\Detail;
use Datev\Entities\ClientMasterData\LegalForms\LegalFormID;
use Datev\Entities\Common\Addresses\Address;
use Datev\Entities\Common\NumberStandardized;
use Datev\Entities\DocumentManagement\Domains\Domain;
use Datev\Entities\Online\AccountingExtfFiles\Jobs\ExtfJobs;
use Datev\Entities\Online\Common\Documents\BinaryDocument;
use Datev\Entities\Online\Common\Errors\ProblemDetail;
use Datev\Entities\Payroll\Clients\Client as PayrollClient;
use Datev\Entities\Payroll\Employees\Groups\Accountings\EmployeeGroupAccounting;
use ERRORToolkit\LoggerRegistry;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/**
 * Teilantworten, neue Werte und Eigenheiten einzelner Felder. Die Breite prüft OpenApiEntityContractTest.
 */
class EntityHydrationTest extends TestCase {
    protected function setUp(): void {
        LoggerRegistry::setLogger(new NullLogger);
    }

    protected function tearDown(): void {
        LoggerRegistry::resetLogger();
    }

    /** datev-entities-01, -07: Ein Auftrag mit Lücken kostet nicht die ganze Liste. */
    public function test_a_job_with_gaps_does_not_cost_the_list(): void {
        $jobs = new ExtfJobs([
            ['id' => 'a', 'result' => 'pending', 'label' => null, 'validation_details' => null],
            ['id' => 'b', 'result' => 'cancelled', 'number_of_accounting_records' => 'n/a'],
            ['id' => 'c', 'result' => 'succeeded', 'number_of_accounting_records' => 3],
        ]);

        $this->assertSame(['a', 'b', 'c'], array_map(static fn ($job) => $job->getId(), $jobs->getValues()));
        $this->assertSame([null, null, 3], array_map(static fn ($job) => $job->getNumberOfAccountingRecords(), $jobs->getValues()));
        $this->assertSame(['pending', null, 'succeeded'], array_map(static fn ($job) => $job->getResult()?->value, $jobs->getValues()));
    }

    /** datev-entities-07 */
    public function test_a_number_with_leading_zeros_is_read(): void {
        $this->assertSame(123, (new AccountingClient(['number' => '00123']))->getNumber());
    }

    /** datev-entities-07 */
    public function test_a_problem_with_empty_fields_does_not_hide_the_error(): void {
        $problem = ProblemDetail::tryFromResponse(new Response(400, [], '{"title":"Bad Request","status":"400","detail":null,"instance":["x"],"requestId":"r-1"}'));

        $this->assertSame(['Bad Request', 400, null, null, 'r-1'], [$problem?->getTitle(), $problem?->getStatus(), $problem?->getDetail(), $problem?->getInstance(), $problem?->getRequestId()]);
        foreach (['', '[]', '[{"title":"x"}]', '"x"', '<html>'] as $body) {
            $this->assertNull(ProblemDetail::tryFromResponse(new Response(500, [], $body)), $body);
        }
    }

    /** datev-entities-06 */
    public function test_a_historized_value_may_lack_its_date(): void {
        $unlimited = new CompanyName(['value' => 'ACME', 'valid_from' => null]);
        $this->assertSame('ACME', $unlimited->getValue());
        $this->assertNull($unlimited->getValidFrom());

        $this->assertSame([['value' => 'ACME', 'valid_from' => null]], (new CompanyNames(['ACME']))->toArray());
        $this->assertTrue((new LegalFormID(5))->isValid());
        $this->assertSame('2026-02-01', (new LegalFormID(['value' => 5, 'valid_from' => '2026-02-01']))->getValidFrom()?->format('Y-m-d'));
        $this->assertSame(['valid_from'], array_keys((new CompanyName(['value' => 'ACME', 'valid_from' => 'morgen']))->getPayloadErrors()));
    }

    /** datev-entities-08, -09 */
    public function test_getters_return_what_the_response_carried(): void {
        $this->assertSame('Erika Muster', (new EmployeeGroupAccounting(['contact_person' => 'Erika Muster']))->getContactPerson());
        $this->assertCount(1, (new Detail(['locations_of_head_office' => [['value' => 'Nürnberg', 'valid_from' => '2026-01-01']]]))->getLocationsOfHeadOffices()?->getValues() ?? []);
        $this->assertCount(1, (new PayrollClient(['employee_group_accountings' => [['number' => '1']]]))->getEmployeeGroupAccountings()?->getValues() ?? []);
    }

    /** datev-entities-11 */
    public function test_a_partial_correspondence_partner_can_be_written_back(): void {
        $domain = new Domain(['correspondence_partner' => ['link' => 'https://localhost/correspondence-partners/1']]);

        $this->assertSame(['correspondence_partner' => ['link' => 'https://localhost/correspondence-partners/1']], $domain->toArray());
    }

    /** datev-entities-02, -17 */
    public function test_an_empty_entity_answers_every_question(): void {
        $this->assertFalse((new NumberStandardized)->isValid());
        $this->assertSame('', (new Address)->getFullAddress());
        $this->assertSame('90429 Nürnberg', (new Address(['postal_code' => '90429', 'city' => 'Nürnberg']))->getFullAddress());
    }

    /**
     * @return array<string, array{string, string|null}>
     */
    public static function dispositions(): array {
        return [
            'Pfad' => ['attachment; filename="../../../etc/cron.d/x.pdf"', 'x.pdf'],
            'Windows-Pfad' => ['attachment; filename="..\\\\..\\\\x.pdf"', 'x.pdf'],
            'kodierter Pfad' => ["attachment; filename*=UTF-8''..%2F..%2Fx.pdf", 'x.pdf'],
            'RFC 8187' => ["attachment; filename=\"Lohn.pdf\"; filename*=UTF-8''Lohn%20M%C3%A4rz.pdf", 'Lohn März.pdf'],
            'Latin-1' => ["attachment; filename*=ISO-8859-1''M%E4rz.pdf", 'März.pdf'],
            'Nullbyte' => ["attachment; filename*=UTF-8''x.pdf%00.txt", 'x.pdf.txt'],
            'nur Pfad' => ['attachment; filename=".."', null],
            'ohne Name' => ['attachment', null],
        ];
    }

    /** datev-entities-14 */
    #[DataProvider('dispositions')]
    public function test_a_file_name_is_a_name_and_no_path(string $disposition, ?string $expected): void {
        $this->assertSame($expected, BinaryDocument::fromResponse(new Response(200, ['Content-Disposition' => $disposition], 'x'))->filename);
    }
}
