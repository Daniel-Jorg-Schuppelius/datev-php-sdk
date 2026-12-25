<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountPostingTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities\Accounting;

use Datev\Entities\Accounting\AccountPostings\{AccountPosting, AccountPostings};
use Tests\Contracts\EntityTest;

class AccountPostingTest extends EntityTest {
    public function test_create_account_posting(): void {
        $data = [
            "id" => 1,
            "account_number" => 1800,
            "accounting_transaction_key" => 0,
            "amount_entered" => 1500.50,
            "billing_reference" => "RE-2024-001",
        ];

        $posting = new AccountPosting($data);
        $this->assertInstanceOf(AccountPosting::class, new AccountPosting);
        $this->assertInstanceOf(AccountPosting::class, $posting);
        $this->assertEquals(1, $posting->getID()?->getValue());
    }

    public function test_create_account_postings(): void {
        $data = [
            "content" => [
                [
                    "id" => 1,
                    "account_number" => 1800,
                    "amount_entered" => 1000.00,
                ],
                [
                    "id" => 2,
                    "account_number" => 4400,
                    "amount_entered" => 2000.00,
                ],
            ],
        ];

        $postings = new AccountPostings($data);
        $this->assertInstanceOf(AccountPostings::class, $postings);
        $this->assertCount(2, $postings->getValues());
    }
}
