<?php
declare(strict_types=1);


namespace ShishovVitaly\RequisitesValidator\Tests;

use PHPUnit\Framework\TestCase;
use ShishovVitaly\RequisitesValidator\Inn;

final class InnTest extends TestCase
{
    public function testValidTenDigit():void
    {
        self::assertTrue(Inn::isValue('7707083893'));
    }

}