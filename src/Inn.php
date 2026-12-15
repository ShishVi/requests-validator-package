<?php
declare(strict_types=1);

namespace ShishovVitaly\RequisitesValidator;

final readonly class Inn
{
    private const array WEIGHTS_10 = [2, 4, 10, 3, 5, 9, 4, 6, 8];
    private const array WEIGHTS_11 = [7, 2, 4, 10, 3, 5, 9, 4, 6, 8];
    private const array WEIGHTS_12 = [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8];

    public static function normalize(string $inn):string
    {
        return preg_replace('/[\s\x{00A0}\-]+/u', '', $inn) ?? '';
    }

    /**
     * Взвешенная сумма цифр → остаток по модулю 11; остаток 10 → цифра 0.
     *
     * @param int[] $digits  цифры без контрольной(ых)
     * @param int[] $weights веса той же длины
     */
    private static function weightedMod11(array $digits, array $weights):int
    {
        $sum = 0;
        foreach($weights as $i => $weight){
            $sum += $digits[$i] * $weight;
        }
        $remainder = $sum % 11;
        return $remainder === 10 ? 0 : $remainder;
    }

    /**
     * Ожидаемые контрольные цифры ИНН.
     * 10 цифр → [контрольная], 12 цифр → [n11, n12];
     * null — неверный формат (не 10/12 цифр).
     *
     * @return int[]|null
     */
    public static function checkDigits(string $inn): ?array
    {
        $inn = self::normalize($inn);

        if(!preg_match('/^(?:\d{10}|\d{12})$/', $inn)){
            return null;
        }

        $digits = array_map('intval', str_split($inn));

        if(count($digits) === 10){
            return[self::weightedMod11($digits, self::WEIGHTS_10)];
        }

        return [
            self::weightedMod11(array_slice($digits, 0, 10), self::WEIGHTS_11),
            self::weightedMod11(array_slice($digits, 0, 11), self::WEIGHTS_12),
        ];
    }

    public static function isValid(string $inn): bool
    {
        $inn = self::normalize($inn);
        $expected = self::checkDigits($inn);

        if($expected === null){
            return false;
        }

        $actual = array_map('intval', str_split(substr($inn, -count($expected))));

        return $actual === $expected;
    }

    /**
     * Последняя (основная) контрольная цифра ИНН — для отладки и тестов.
     */
    public static function checksum(string $inn):?int
    {
        $digits = self::checkDigits($inn);
        return $digits === null ? null : $digits[count($digits) - 1];
    }

}