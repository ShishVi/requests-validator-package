<?php
declare(strict_types=1);


namespace ShishovVitaly\RequisitesValidator\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ShishovVitaly\RequisitesValidator\Inn;

final class InnTest extends TestCase
{
    #[DataProvider('validProvider')]
    public function testValid(string $inn):void
    {
        self::assertTrue(Inn::isValid($inn));
    }

    public static function validProvider():iterable
    {
        yield '10 цифр' => ['7707083893'];
        yield '12 цифр' => ['500100732259'];
        yield 'с пробелами и дефисами' => ['7707 083-893'];
        yield 'остаток 10 → контрольная 0' => ['7707083830'];
    }

    #[DataProvider('invalidProvider')]
    public function testInvalid(string $inn):void
    {
        self::assertFalse(Inn::isValid($inn));
    }
    public static function invalidProvider():iterable
    {
        yield 'неверная контрольная' => ['7707083894'];
        yield 'перестановка 8 и 9' => ['7707083983'];
        yield 'буквы' => ['77070838AA'];
        yield '11 цифр' => ['77070838931'];
        yield 'пустая строка' => [''];
    }

    public function testCheckDigitsAndChecksum(): void
    {
        self::assertSame([3], Inn::checkDigits('7707083893'));
        self::assertSame([5, 9], Inn::checkDigits('500100732259'));
        self::assertSame(3, Inn::checksum('7707083893'));
        self::assertNull(Inn::checksum('abc'));
    }

}