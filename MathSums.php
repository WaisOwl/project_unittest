<?php
class MathSums
{

    public function sumIntegers(int $n): int
    {
        $sum = 0;
        for ($i = 0; $i <= $n; $i++) {
            $sum += $i;
        }
        return $sum;
    }
}
// Pasado el parametro $n calcule la suma de los numeros comenzando desde cero hasta el numero n
// Ejemplo $n=15 0+1+2+3+4+5+6+7+8+9+10+11+12+13+14+15.

