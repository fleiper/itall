<?php

namespace App\Services;

class CalculatorService
{
    public function evaluate(string $expression)
    {
        $expression = trim($expression);

        /*
        =====================================
        EQUAÇÃO DE SEGUNDO GRAU
        quad(a,b,c)
        =====================================
        */

        if (preg_match('/quad\(([-0-9.]+),([-0-9.]+),([-0-9.]+)\)/', $expression, $matches)) {

            $a = (float)$matches[1];
            $b = (float)$matches[2];
            $c = (float)$matches[3];

            $delta = ($b * $b) - (4 * $a * $c);

            if ($delta < 0) {
                throw new \Exception("Delta negativo");
            }

            $x1 = (-$b + sqrt($delta)) / (2 * $a);
            $x2 = (-$b - sqrt($delta)) / (2 * $a);

            return [
                'x1' => $x1,
                'x2' => $x2
            ];
        }

        /*
        =====================================
        LOG BASE 10
        log(100)
        =====================================
        */

        if (preg_match('/log\(([-0-9.]+)\)/', $expression, $matches)) {

            return log10((float)$matches[1]);
        }

        /*
        =====================================
        LOG NATURAL
        ln(2)
        =====================================
        */

        if (preg_match('/ln\(([-0-9.]+)\)/', $expression, $matches)) {

            return log((float)$matches[1]);
        }

        /*
        =====================================
        POTÊNCIA
        pow(2,8)
        =====================================
        */

        if (preg_match('/pow\(([-0-9.]+),([-0-9.]+)\)/', $expression, $matches)) {

            return pow(
                (float)$matches[1],
                (float)$matches[2]
            );
        }

        /*
        =====================================
        EXPRESSÕES BÁSICAS
        =====================================
        */

        if (!preg_match('/^[0-9+\-*\/(). ]+$/', $expression)) {
            throw new \Exception('Expressão inválida');
        }

        return eval("return {$expression};");
    }
}