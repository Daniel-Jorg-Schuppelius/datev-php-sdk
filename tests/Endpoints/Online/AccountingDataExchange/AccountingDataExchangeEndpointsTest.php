<?php
/*
 * Created on   : Fri Jul 03 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountingDataExchangeEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\AccountingDataExchange;

use Datev\API\Online\Endpoints\AccountingDataExchange\{
    AccountPostingsEndpoint,
    AccountPostingsJobsEndpoint,
    AccountingSequencesEndpoint,
    AgriculturalFinancialStatementEndpoint,
    FiscalYearsEndpoint,
    GeneralLedgerAccountsEndpoint,
    JobsEndpoint,
    OpenItemsEndpoint,
    OpenItemsJobsEndpoint,
    SumsAndBalancesEndpoint,
    SumsAndBalancesQuantityAndWeightEndpoint,
    SumsAndBalancesQuantityAndWeightJobsEndpoint,
    TermsOfPaymentEndpoint
};
use Datev\API\Online\OnlineService;
use Datev\API\Online\Support\JobPoller;
use Datev\Entities\Online\AccountingDataExchange\FiscalYears\{FiscalYear, FiscalYears};
use Datev\Entities\Online\AccountingDataExchange\OpenItems\OpenItem;
use Datev\Enums\Online\{DataExchangeClearedType, DataExchangeJobState, DataExchangeRecordType};
use Tests\Contracts\OnlineEndpointTest;

class AccountingDataExchangeEndpointsTest extends OnlineEndpointTest {
    private const CLIENT_ID = 'f81d4fae-7dec-11d0-a765-00a0c91e6bf6';

    private const FISCAL_YEAR_ID = '2026-01-01';

    private const JOB_ID = 'aaaa1111-2222-3333-4444-555566667777';

    protected function getService(): OnlineService {
        return OnlineService::AccountingDataExchange;
    }

    private function fiscalYearBase(): string {
        return 'clients/' . self::CLIENT_ID . '/fiscal-years/' . self::FISCAL_YEAR_ID;
    }

    public function test_search_fiscal_years_ndjson(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $ndjson = json_encode(['accountLength' => 4, 'yearBegin' => '2026-01-01', 'yearEnd' => '2026-12-31', 'isInvoiceDateCheckOn' => true])
            . "\n"
            . json_encode(['accountLength' => 4, 'yearBegin' => '2025-01-01', 'yearEnd' => '2025-12-31', 'isInvoiceDateCheckOn' => false]);

        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/fiscal-years', 200, $ndjson, ['Content-Type' => 'application/x-ndjson']);

        $endpoint = new FiscalYearsEndpoint($this->client, self::CLIENT_ID);
        $years = $endpoint->search();

        $this->assertInstanceOf(FiscalYears::class, $years);
        $this->assertSame(2, $years->count());
        $first = $years->getFirstValue();
        $this->assertNotNull($first);
        $this->assertSame(4, $first->getAccountLength());
        $this->assertTrue($first->isInvoiceDateCheckOn());
    }

    public function test_get_fiscal_year(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse(
            'GET',
            $this->fiscalYearBase(),
            200,
            json_encode(['accountLength' => 6, 'yearBegin' => self::FISCAL_YEAR_ID]),
            ['Content-Type' => 'application/x-ndjson']
        );

        $endpoint = new FiscalYearsEndpoint($this->client, self::CLIENT_ID);
        $year = $endpoint->get(self::FISCAL_YEAR_ID);

        $this->assertInstanceOf(FiscalYear::class, $year);
        $this->assertSame(6, $year->getAccountLength());
    }

    public function test_account_postings_job_flow(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', $this->fiscalYearBase() . '/account-postings?documentLinks=true', 202, ['jobId' => self::JOB_ID]);
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/jobs/' . self::JOB_ID . '/state', 200, ['jobState' => 'COMPLETED']);

        $ndjson = json_encode([
            'accountNumber' => 10000, 'amountDebit' => 119.0, 'currencyCode' => 'EUR',
            'recordType' => 'financial_accounting', 'postingDescription' => 'Testbuchung',
            'documentLink' => ['sourceSystem' => 'duo', 'documentGuid' => 'abc-123'],
        ]);
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/account-postings-jobs/' . self::JOB_ID . '?page=1', 200, $ndjson, [
            'Content-Type' => 'application/x-ndjson',
            'x-current-page' => '1',
            'x-page-size' => '100000',
            'x-total-count' => '1',
            'x-total-pages' => '1',
        ]);

        $postingsEndpoint = new AccountPostingsEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID);
        $job = $postingsEndpoint->createJob(true);
        $this->assertSame(self::JOB_ID, $job?->getJobId());
        $post = ($this->mockClient?->getRecordedRequests() ?? [])[0];
        $this->assertArrayNotHasKey('json', $post['options']);
        $this->assertFalse($post['options']['retry_non_idempotent']);

        $jobsEndpoint = new JobsEndpoint($this->client, self::CLIENT_ID);
        $state = $jobsEndpoint->waitForJob(self::JOB_ID, new JobPoller(5, 1));
        $this->assertSame(DataExchangeJobState::Completed, $state?->getJobState());

        $resultEndpoint = new AccountPostingsJobsEndpoint($this->client, self::CLIENT_ID);
        $page = $resultEndpoint->getPage(self::JOB_ID, 1);

        $this->assertSame(1, $page->getItems()?->count());
        $this->assertSame(1, $page->getPageMeta()?->currentPage);
        $this->assertFalse($page->hasNext());

        $posting = $page->getItems()->getFirstValue();
        $this->assertNotNull($posting);
        $this->assertSame(10000, $posting->getAccountNumber());
        $this->assertSame(DataExchangeRecordType::FinancialAccounting, $posting->getRecordType());
        $this->assertSame('abc-123', $posting->getDocumentLink()?->getDocumentGuid());
    }

    public function test_master_data_lists_ndjson(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', $this->fiscalYearBase() . '/accounting-sequences', 200, json_encode(['accountingSequenceId' => 1, 'recordType' => 'financial_accounting']), ['Content-Type' => 'application/x-ndjson']);
        $this->registerMockResponse('GET', $this->fiscalYearBase() . '/general-ledger-accounts', 200, json_encode(['accountNumber' => 4400, 'caption' => 'Erlöse']), ['Content-Type' => 'application/x-ndjson']);
        $this->registerMockResponse('GET', $this->fiscalYearBase() . '/terms-of-payment', 200, json_encode(['id' => 1, 'caption' => '14 Tage netto', 'paymentDueInDays' => ['dueDateNet' => 14]]), ['Content-Type' => 'application/x-ndjson']);
        $this->registerMockResponse('GET', $this->fiscalYearBase() . '/sums-and-balances', 200, json_encode(['accountNumber' => 4400, 'balance' => 100.5, 'sumsAndBalancesMonthValues' => [['monthlyBalance' => 100.5, 'fiscalYearMonth' => 1]]]), ['Content-Type' => 'application/x-ndjson']);

        $sequences = (new AccountingSequencesEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->search();
        $this->assertSame(1, $sequences?->count());

        $accounts = (new GeneralLedgerAccountsEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->search();
        $this->assertSame('Erlöse', $accounts?->getFirstValue()?->getCaption());

        $terms = (new TermsOfPaymentEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->search();
        $this->assertSame(14, $terms?->getFirstValue()?->getPaymentDueInDays()?->getDueDateNet());

        $sums = (new SumsAndBalancesEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->search();
        // getBalance() liefert Money (kanonischer Dezimalstring), nicht float.
        $this->assertSame('100.50', $sums?->getFirstValue()?->getBalance()?->getAmount());
        $this->assertSame(1, $sums->getFirstValue()->getSumsAndBalancesMonthValues()?->count());
    }

    public function test_agricultural_financial_statement_csv(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', $this->fiscalYearBase() . '/agricultural-financial-statement', 200, "a;b;c\n1;2;3", [
            'Content-Type' => 'text/csv',
            'plausibility' => 'PLAUSIBLE',
            'timestamp' => '2026-07-03T10:00:00Z',
        ]);

        $endpoint = new AgriculturalFinancialStatementEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID);
        $statement = $endpoint->getStatement();

        $this->assertNotNull($statement);
        $this->assertStringContainsString('a;b;c', $statement->csv);
        $this->assertSame('PLAUSIBLE', $statement->plausibility);
    }

    public function test_sums_and_balances_quantity_and_weight_job_flow(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', $this->fiscalYearBase() . '/sums-and-balances-quantity-and-weight', 202, ['jobId' => self::JOB_ID]);
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/sums-and-balances-quantity-and-weight-jobs/' . self::JOB_ID, 200, json_encode(['accountNumber' => 4400, 'openingBalance' => 5.5]), ['Content-Type' => 'application/x-ndjson']);

        $job = (new SumsAndBalancesQuantityAndWeightEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->createJob();
        $this->assertSame(self::JOB_ID, $job?->getJobId());

        $result = (new SumsAndBalancesQuantityAndWeightJobsEndpoint($this->client, self::CLIENT_ID))->getResult(self::JOB_ID);
        $this->assertSame(4400, $result?->getFirstValue()?->getAccountNumber());
    }

    public function test_open_items_job_flow(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', $this->fiscalYearBase() . '/open-items', 202, ['jobId' => self::JOB_ID]);
        $ndjson = json_encode([
            'accountNumber' => 10000, 'amountDebit' => 119.0, 'currencyCode' => 'EUR', 'isCleared' => false,
            'documentField1' => 'RE-0815', 'dueDate' => '2026-08-20T00:00:00Z', 'assessmentYear' => null,
            'documentLink' => ['sourceSystem' => 'DDMS', 'documentGuid' => 'abc-123'],
        ]) . "\n" . json_encode(['accountNumber' => 70000, 'amountCredit' => 50.5, 'isCleared' => true]);
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/open-items-jobs/' . self::JOB_ID, 200, $ndjson, [
            'Content-Type' => 'application/x-ndjson',
            'x-current-page' => '2',
            'x-page-size' => '2',
            'x-total-count' => '4',
            'x-total-pages' => '2',
        ]);

        $job = (new OpenItemsEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->createJob(DataExchangeClearedType::All, true);
        $this->assertSame(self::JOB_ID, $job?->getJobId());

        $page = (new OpenItemsJobsEndpoint($this->client, self::CLIENT_ID))->getPage(self::JOB_ID, 2);

        $requests = $this->mockClient?->getRecordedRequests() ?? [];
        $this->assertCount(2, $requests);
        $this->assertSame('POST', $requests[0]['method']);
        $this->assertSame($this->fiscalYearBase() . '/open-items?isClearedType=ALL&includeDocumentLink=true', $requests[0]['uri']);
        $this->assertArrayNotHasKey('json', $requests[0]['options'], 'Die Operation hat keinen Request-Body.');
        $this->assertFalse($requests[0]['options']['retry_non_idempotent'], 'Der Job-Start darf nicht wiederholt werden.');
        $this->assertSame('clients/' . self::CLIENT_ID . '/open-items-jobs/' . self::JOB_ID . '?page=2', $requests[1]['uri']);
        $this->assertSame('application/x-ndjson', $requests[1]['options']['headers']['Accept']);

        $this->assertSame(2, $page->getItems()?->count());
        $this->assertSame(2, $page->getPageMeta()?->currentPage);
        $this->assertFalse($page->hasNext());

        $item = $page->getItems()->getFirstValue();
        $this->assertInstanceOf(OpenItem::class, $item);
        $this->assertSame('119.00', $item->getAmountDebit()?->getAmount());
        $this->assertSame('RE-0815', $item->getDocumentField1());
        $this->assertFalse($item->isCleared());
        $this->assertNull($item->getAssessmentYear());
        $this->assertSame('abc-123', $item->getDocumentLink()?->getDocumentGuid());
        $this->assertTrue($page->getItems()->getValues()[1]->isCleared());
    }

    public function test_open_items_job_defaults_to_open_items_without_document_links(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', $this->fiscalYearBase() . '/open-items', 202, ['jobId' => self::JOB_ID]);

        (new OpenItemsEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->createJob();

        $requests = $this->mockClient?->getRecordedRequests() ?? [];
        $this->assertSame($this->fiscalYearBase() . '/open-items?isClearedType=OPEN_ITEM', $requests[0]['uri']);
    }

    public function test_boolean_query_parameters_go_out_as_true_and_false(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', $this->fiscalYearBase() . '/general-ledger-accounts', 200, json_encode(['accountNumber' => 4400]), ['Content-Type' => 'application/x-ndjson']);

        (new GeneralLedgerAccountsEndpoint($this->client, self::CLIENT_ID, self::FISCAL_YEAR_ID))->search(['onlyBooked' => true, 'includesPersonalAccounts' => false]);

        $requests = $this->mockClient?->getRecordedRequests() ?? [];
        $this->assertSame($this->fiscalYearBase() . '/general-ledger-accounts?onlyBooked=true&includesPersonalAccounts=false', $requests[0]['uri']);
    }
}
