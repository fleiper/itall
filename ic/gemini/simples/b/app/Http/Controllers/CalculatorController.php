<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class CalculatorController extends Controller
{
    public function calculate(Request $request)
    {
        $request->validate([
            'expression' => 'required|string'
        ]);

        $expression = $request->input('expression');

        try {
            // 1. Verifica se é uma equação de segundo grau: ax^2 + bx + c = 0
            if (str_contains($expression, 'x^2') || str_contains($expression, 'x')) {
                return response()->json([
                    'success' => true,
                    'result' => $this->solveQuadratic($expression)
                ]);
            }

            // 2. Processa funções científicas normais (log, ln)
            $sanitizedExpression = $this->sanitizeAndTranslate($expression);

            // 3. Avalia a expressão de forma segura
            $result = $this->evaluate($sanitizedExpression);

            return response()->json([
                'success' => true,
                'result' => $result
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    private function sanitizeAndTranslate(string $expr): string
    {
        // Remove espaços em branco e caracteres maliciosos
        $expr = str_replace(' ', '', $expr);
        if (preg_match('/[^0-9\+\-\*\/\(\)\.\,e|log|ln|pow|\^]/i', $expr)) {
            throw new Exception("Caracteres inválidos na expressão.");
        }

        // Traduz potências simples (ex: 2^3 vira pow(2,3))
        // Esta regex captura padrões simples de base^expoente
        $expr = preg_replace('/([0-9\.]+)\^([0-9\.]+)/', 'pow($1,$2)', $expr);

        // Traduz log (base 10) e ln (logaritmo natural) para funções nativas do PHP
        $expr = preg_replace('/log\((.*?)\)/i', 'log10($1)', $expr);
        $expr = preg_replace('/ln\((.*?)\)/i', 'log($1)', $expr);

        return $expr;
    }

    private function evaluate(string $expr)
    {
        // Executa o cálculo via eval de forma controlada após a higienização estrita acima
        $result = null;
        try {
            // Código dinâmico apenas com funções matemáticas permitidas
            $result = eval("return $expr;");
        } catch (\Throwable $t) {
            throw new Exception("Erro de sintaxe matemática.");
        }

        if ($result === false || is_nan((float)$result) || is_infinite((float)$result)) {
            throw new Exception("Cálculo indefinido ou divisão por zero.");
        }

        return $result;
    }

    private function solveQuadratic(string $expr): string
    {
        // Limpa a string para o formato padrão ax^2+bx+c=0
        $expr = str_replace([' ', '=0'], '', $expr);

        // Regex para extrair os coeficientes a, b e c
        // Suporta formatos como: 1x^2-5x+6 ou x^2+4x+4
        preg_match('/(?:(-?\d*)x\^2)?(?:([+-]?\d*)x)?([+-]?\d+)?/', $expr, $matches);

        $a = isset($matches[1]) && $matches[1] !== '' ? ($matches[1] == '-' ? -1 : ($matches[1] == '+' ? 1 : (float)$matches[1])) : 1;
        $b = isset($matches[2]) && $matches[2] !== '' ? ($matches[2] == '-' ? -1 : ($matches[2] == '+' ? 1 : (float)$matches[2])) : 0;
        $c = isset($matches[3]) ? (float)$matches[3] : 0;

        if ($a == 0) {
            throw new Exception("O coeficiente 'a' não pode ser zero em uma equação de 2º grau.");
        }

        $delta = ($b * $b) - (4 * $a * $c);

        if ($delta < 0) {
            return "Sem raízes reais (Δ < 0)";
        }

        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);

        if ($delta == 0) {
            return "x = " . round($x1, 4);
        }

        return "x1 = " . round($x1, 4) . " ; x2 = " . round($x2, 4);
    }
}