<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountingWritesOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Accounting;

use APIToolkit\Entities\ID;
use Closure;
use Datev\API\Desktop\Endpoints\Accounting\{AssetsStocktakingsEndpoint, CostAccountingRecordsEndpoint, CostCenterPropertiesEndpoint, CostCentersEndpoint, CostSequencesEndpoint, CreditorsEndpoint, DebitorsEndpoint, TermsOfPaymentEndpoint, VariousAddressesEndpoint};
use Datev\Entities\Accounting\BatchResponses\BatchResponseMessage;
use Datev\Entities\Accounting\CostAccountingRecords\CostAccountingRecord;
use Datev\Entities\Accounting\CostCenterProperties\CostCenterProperty;
use Datev\Entities\Accounting\CostCenters\CostCenter;
use Datev\Entities\Accounting\CostSequences\CostSequence;
use Datev\Entities\Accounting\Creditors\{Creditor, Creditors};
use Datev\Entities\Accounting\Debitors\{Debitor, Debitors};
use Datev\Entities\Accounting\Stocktakings\{StocktakingRecord, StocktakingRecords};
use Datev\Entities\Accounting\TermsOfPayment\TermOfPayment;
use Datev\Entities\Accounting\VariousAddresses\VariousAddress;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class AccountingWritesOfflineTest extends TestCase {
    private const BASE = '/datev/api/accounting/v1/clients/c-4711/fiscal-years/20250101';
    private const COST_SYSTEM = self::BASE . '/cost-systems/1';

    /**
     * Setzt Mandant, Wirtschaftsjahr, Kostenrechnungskreis und Kostenfolge, soweit der Endpunkt sie kennt.
     *
     * @template T of object
     * @param T $endpoint
     * @return T
     */
    private static function scoped(object $endpoint): object {
        $ids = ['setClientId' => 'c-4711', 'setFiscalYearId' => '20250101', 'setCostSystemId' => '1', 'setCostSequenceId' => '10'];
        foreach ($ids as $setter => $value) {
            if (method_exists($endpoint, $setter)) {
                $endpoint->{$setter}(new ID($value));
            }
        }

        return $endpoint;
    }

    /**
     * @return array<string, array{string, string, Closure(MockClient): mixed, array<string, mixed>, list<string>, mixed}>
     */
    public static function singleWrites(): array {
        $debitor = ['id' => '10099000', 'account_number' => 10099000, 'business_partner_number' => 'BP-17', 'alternative_search_name' => 'Beispielhandel'];
        $creditor = ['id' => '70011000', 'account_number' => 70011000, 'business_partner_number' => 'BP-23', 'alternative_search_name' => 'Musterbedarf'];

        return [
            'debitor create' => ['POST', self::BASE . '/debitors',
                fn (MockClient $m) => self::scoped(new DebitorsEndpoint($m))->create(new Debitor($debitor))?->toString(),
                ['business_partner_number' => 'BP-17'], ['id', 'account_number'], '10099000'],
            'debitor update' => ['PUT', self::BASE . '/debitors/10099000',
                fn (MockClient $m) => self::scoped(new DebitorsEndpoint($m))->update(new ID('10099000'), new Debitor(['id' => '1'] + $debitor)),
                ['id' => '10099000', 'alternative_search_name' => 'Beispielhandel'], ['account_number'], true],
            'creditor create' => ['POST', self::BASE . '/creditors',
                fn (MockClient $m) => self::scoped(new CreditorsEndpoint($m))->create(new Creditor($creditor))?->toString(),
                ['business_partner_number' => 'BP-23'], ['id', 'account_number'], '70011000'],
            'creditor update' => ['PUT', self::BASE . '/creditors/70011000',
                fn (MockClient $m) => self::scoped(new CreditorsEndpoint($m))->update(new ID('70011000'), new Creditor($creditor)),
                ['id' => '70011000'], ['account_number'], true],
            'term of payment create' => ['POST', self::BASE . '/terms-of-payment',
                fn (MockClient $m) => self::scoped(new TermsOfPaymentEndpoint($m))->create(new TermOfPayment(['id' => '9', 'caption' => '30 Tage netto']))?->toString(),
                ['caption' => '30 Tage netto'], ['id'], '123'],
            'term of payment update' => ['PUT', self::BASE . '/terms-of-payment/123',
                fn (MockClient $m) => self::scoped(new TermsOfPaymentEndpoint($m))->update(new ID('123'), new TermOfPayment(['caption' => '14 Tage netto'])),
                ['id' => '123', 'caption' => '14 Tage netto'], [], true],
            'various address create' => ['POST', self::BASE . '/various-addresses',
                fn (MockClient $m) => self::scoped(new VariousAddressesEndpoint($m))->create(new VariousAddress(['business_partner_number' => 'VA-5', 'correspondence_title' => 'Firma']))?->toString(),
                ['business_partner_number' => 'VA-5'], ['id'], '1_-55'],
            'stocktaking update keeps the trailing slash' => ['PUT', self::BASE . '/assets/501/stocktaking/',
                fn (MockClient $m) => self::scoped(new AssetsStocktakingsEndpoint($m))->update(new ID('501'), new StocktakingRecord(['inventory_number' => 'INV-77', 'price' => 10.5])),
                ['inventory_number' => 'INV-77'], [], true],
            'cost center update' => ['PUT', self::COST_SYSTEM . '/cost-centers/1000',
                fn (MockClient $m) => self::scoped(new CostCentersEndpoint($m))->update(new ID('1000'), new CostCenter(['short_name' => 'Verw.', 'email' => 'Kosten.Stelle@example.org'])),
                ['id' => '1000', 'short_name' => 'Verw.', 'email' => 'Kosten.Stelle@example.org'], [], true],
            'cost center property update' => ['PUT', self::COST_SYSTEM . '/cost-center-properties/9',
                fn (MockClient $m) => self::scoped(new CostCenterPropertiesEndpoint($m))->update(new ID('9'), new CostCenterProperty(['description' => 'in Planung'])),
                ['id' => '9', 'description' => 'in Planung'], [], true],
            'cost sequence update' => ['PUT', self::COST_SYSTEM . '/cost-sequences/10',
                fn (MockClient $m) => self::scoped(new CostSequencesEndpoint($m))->update(new ID('10'), new CostSequence(['month' => 5, 'description' => 'Umlage Mai'])),
                ['id' => '10', 'month' => 5], [], true],
            'cost accounting record create' => ['POST', self::COST_SYSTEM . '/cost-sequences/10/cost-accounting-records',
                fn (MockClient $m) => self::scoped(new CostAccountingRecordsEndpoint($m))->create(new CostAccountingRecord(['account_number' => 40000000, 'date' => '2026-05-31', 'amount' => 1300.5, 'cost_center' => 'K100', 'text' => 'Umlage Fuhrpark'])),
                ['amount' => 1300.5, 'cost_center' => 'K100'], [], true],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     * @param array<string, mixed> $expectedFields
     * @param list<string> $absentFields
     */
    #[DataProvider('singleWrites')]
    public function test_single_write_sends_spec_request(string $method, string $uri, Closure $call, array $expectedFields, array $absentFields, mixed $expected): void {
        $mock = new MockClient;
        $mock->registerMockResponse($method, $uri, 204, '', [
            'Link' => "<https://127.0.0.1:58452{$uri}/{$this->idFrom($expected)}>; rel=\"self\"",
        ]);

        $this->assertSame($expected, $call($mock));

        $requests = $mock->getRecordedRequests();
        $this->assertCount(1, $requests);
        $this->assertSame($method, $requests[0]['method']);
        $this->assertSame($uri, $requests[0]['uri']);

        $sent = $requests[0]['options']['json'];
        foreach ($expectedFields as $field => $value) {
            $this->assertSame($value, $sent[$field] ?? null, "Feld {$field}");
        }
        foreach ($absentFields as $field) {
            $this->assertArrayNotHasKey($field, $sent);
        }

        if ($method === 'POST') {
            $this->assertFalse($requests[0]['options']['retry_non_idempotent'], 'POST darf nie wiederholt werden.');
        }
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function stocktakingResponses(): array {
        return [
            'Liste laut Spec' => [[['id' => 's-1', 'inventory_number' => 'INV-1'], ['id' => 's-2', 'inventory_number' => 'INV-2']]],
            'Einzelobjekt' => [['id' => 's-1', 'inventory_number' => 'INV-1']],
        ];
    }

    #[DataProvider('stocktakingResponses')]
    public function test_stocktaking_of_one_asset_reads_the_list(mixed $response): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', self::BASE . '/assets/a-7/stocktaking/', 200, $response);
        $endpoint = self::scoped(new AssetsStocktakingsEndpoint($mock));

        $records = $endpoint->searchByAssetId(new ID('a-7'));
        $first = $endpoint->getByAssetId('a-7');

        $this->assertInstanceOf(StocktakingRecords::class, $records);
        $this->assertCount(array_is_list($response) ? 2 : 1, $records->getValues());
        $this->assertSame('INV-1', $first?->getInventoryNumber());
        $this->assertSame(self::BASE . '/assets/a-7/stocktaking/', $mock->getRecordedRequests()[0]['uri']);
    }

    public function test_stocktaking_of_one_asset_requires_client_and_fiscal_year(): void {
        $this->expectException(InvalidArgumentException::class);

        (new AssetsStocktakingsEndpoint(new MockClient))->getByAssetId('a-7');
    }

    public function test_create_accepts_200_with_notifications(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/debitors', 200, ['notifications' => []], [
            'Link' => '<https://127.0.0.1:58452' . self::BASE . '/debitors/10099001>; rel="self"',
        ]);

        $id = self::scoped(new DebitorsEndpoint($mock))->create(new Debitor(['business_partner_number' => 'BP-18']));

        $this->assertSame('10099001', $id?->toString());
    }

    /**
     * @return array<string, array{string, Closure(MockClient): mixed}>
     */
    public static function batchWrites(): array {
        return [
            'debitors' => ['/debitors', fn (MockClient $m) => self::scoped(new DebitorsEndpoint($m))->updateBatch(new Debitors([
                ['id' => '10099000', 'account_number' => 10099000, 'alternative_search_name' => 'Erster'],
                ['id' => '10099001', 'account_number' => 10099001, 'alternative_search_name' => 'Zweiter'],
            ]))],
            'creditors' => ['/creditors', fn (MockClient $m) => self::scoped(new CreditorsEndpoint($m))->updateBatch(new Creditors([
                ['id' => '70011000', 'account_number' => 70011000, 'alternative_search_name' => 'Erster'],
                ['id' => '70011001', 'account_number' => 70011001, 'alternative_search_name' => 'Zweiter'],
            ]))],
        ];
    }

    /**
     * @param Closure(MockClient): mixed $call
     */
    #[DataProvider('batchWrites')]
    public function test_batch_update_sends_merge_patch_and_reads_batch_response(string $suffix, Closure $call): void {
        $mock = new MockClient;
        $mock->registerMockResponse('PUT', self::BASE . $suffix, 409, [
            'id' => 'batch-1',
            'succeeded' => [['id' => 'a', 'index' => '0']],
            'failed' => [['id' => 'b', 'index' => '1', 'additional_messages' => []]],
        ]);

        $result = $call($mock);

        $this->assertInstanceOf(BatchResponseMessage::class, $result);
        $this->assertSame('batch-1', $result->getID());
        $this->assertSame('a', $result->getSucceeded()?->getValues()[0]->getID());
        $this->assertSame('1', $result->getFailed()?->getValues()[0]->getIndex());

        $request = $mock->getRecordedRequests()[0];
        $this->assertSame('PUT', $request['method']);
        $this->assertSame('application/merge-patch+json', $request['options']['headers']['Content-Type']);
        $this->assertCount(2, $request['options']['json']);
        $this->assertSame('Zweiter', $request['options']['json'][1]['alternative_search_name']);
        $this->assertArrayNotHasKey('account_number', $request['options']['json'][0], 'account_number ist die ID und darf nicht im PUT stehen.');
        $this->assertArrayHasKey('id', $request['options']['json'][0], 'Ohne id ordnet DATEV den Satz nicht zu.');
    }

    private function idFrom(mixed $expected): string {
        return is_string($expected) ? $expected : 'unused';
    }
}
