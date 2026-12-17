<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmailAddressTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities\Common;

use Datev\Entities\Common\EmailAddress;
use Tests\Contracts\EntityTest;

class EmailAddressTest extends EntityTest {
    public function test_create_email_address(): void {
        $emailAddress = new EmailAddress("max.mustermann@example.de");

        $this->assertInstanceOf(EmailAddress::class, $emailAddress);
        $this->assertEquals("max.mustermann@example.de", $emailAddress->getValue());
    }

    public function test_address_goes_back_as_delivered(): void {
        $emailAddress = new EmailAddress(" Max.Mustermann@Example.de ");

        $this->assertSame(['email' => 'Max.Mustermann@Example.de'], $emailAddress->toArray());
        $this->assertTrue($emailAddress->equals(new EmailAddress('max.mustermann@example.de')));
    }
}
