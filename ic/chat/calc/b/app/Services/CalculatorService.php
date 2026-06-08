<?php

namespace App\Services;

use Exception;

class CalculatorService
{
    public function calcular(string $expressao): string
    {
        $expressao = trim($expressao);

        if (empty($expressao)) {
            throw new Exception('Expressão inválida ou incompleta', 400);
        }

        if (preg_match('/\/\s*0(?!\d)/', $expressao)) {
            throw new Exception('Divisão por zero', 422);
        }

        $expressao = preg_replace_callback('/sqrt\((.*?)\)/', function ($match) {
            return sqrt($match[1]);
        }, $expressao);

        $expressao = preg_replace_callback('/log\((.*?)\)/', function ($match) {
            return log10($match[1]);
        }, $expressao);

        $expressao = preg_replace_callback('/ln\((.*?)\)/', function ($match) {
            return log($match[1]);
        }, $expressao);

        $expressao = preg_replace_callback('/pow\((.*?),(.*?)\)/', function ($match) {
            return pow($match[1], $match[2]);
        }, $expressao);

        $expressao = preg_replace_callback('/(\d+)\^(\d+)/', function ($match) {
            return pow($match[1], $match[2]);
        }, $expressao);

        $expressao = preg_replace_callback('/fat\((.*?)\)/', function ($match) {
            return $this->fatorial($match[1]);
        }, $expressao);

        $expressao = preg_replace_callback('/(\d+)!/', function ($match) {
            return $this->fatorial($match[1]);
        }, $expressao);

        try {
            $resultado = eval("return {$expressao};");
        } catch (\Throwable $e) {
            throw new Exception('Expressão inválida ou incompleta', 400);
        }

        return (string)$resultado;
    }

    public function calcularEquacaoSegundoGrau(float $a, float $b, float $c): array
    {
        $delta = ($b * $b) - (4 * $a * $c);

        if ($delta < 0) {
            throw new Exception('Equação sem raízes reais', 400);
        }

        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);

        return [
            'x1' => $x1,
            'x2' => $x2
        ];
    }

    private function fatorial($numero): int
    {
        if ($numero < 0 || floor($numero) != $numero) {
            throw new Exception(
                'Fatorial de número negativo ou não-inteiro',
                400
            );
        }

        $resultado = 1;

        for ($i = 1; $i <= $numero; $i++) {
            $resultado *= $i;
        }

        return $resultado;
    }
}