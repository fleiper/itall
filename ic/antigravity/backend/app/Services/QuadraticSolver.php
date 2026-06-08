<?php

namespace App\Services;

use Exception;

class QuadraticSolver
{
    /**
     * Resolve uma equação de segundo grau do tipo ax^2 + bx + c = 0.
     *
     * @param float $a
     * @param float $b
     * @param float $c
     * @return array
     * @throws Exception
     */
    public function solve(float $a, float $b, float $c): array
    {
        if ($a == 0.0) {
            // Se a for zero, trata-se de uma equação de primeiro grau: bx + c = 0
            if ($b == 0.0) {
                if ($c == 0.0) {
                    throw new Exception("Infinitas soluções (equação identidade).");
                }
                throw new Exception("Equação impossível (sem soluções).");
            }
            $x = -$c / $b;
            return [
                'type' => 'linear',
                'formula' => "{$b}x + {$c} = 0",
                'roots' => [$x],
                'steps' => [
                    'Identificada equação linear: a = 0',
                    "Isolando x: x = -c / b",
                    "x = -({$c}) / {$b}",
                    "x = {$x}"
                ]
            ];
        }

        $delta = ($b * $b) - (4 * $a * $c);
        $steps = [
            "Equação identificada: ({$a})x² + ({$b})x + ({$c}) = 0",
            "Calculando Delta (Δ) = b² - 4ac",
            "Δ = ({$b})² - 4 * ({$a}) * ({$c})",
            "Δ = " . ($b * $b) . " - (" . (4 * $a * $c) . ")",
            "Δ = {$delta}"
        ];

        if ($delta > 0) {
            $sqrtDelta = sqrt($delta);
            $x1 = (-$b + $sqrtDelta) / (2 * $a);
            $x2 = (-$b - $sqrtDelta) / (2 * $a);

            $steps[] = "Δ > 0: A equação possui duas raízes reais distintas.";
            $steps[] = "x = (-b ± √Δ) / 2a";
            $steps[] = "x1 = (-({$b}) + {$sqrtDelta}) / (2 * {$a})";
            $steps[] = "x1 = " . (-$b + $sqrtDelta) . " / " . (2 * $a);
            $steps[] = "x1 = {$x1}";
            $steps[] = "x2 = (-({$b}) - {$sqrtDelta}) / (2 * {$a})";
            $steps[] = "x2 = " . (-$b - $sqrtDelta) . " / " . (2 * $a);
            $steps[] = "x2 = {$x2}";

            return [
                'type' => 'real_distinct',
                'a' => $a,
                'b' => $b,
                'c' => $c,
                'delta' => $delta,
                'roots' => [$x1, $x2],
                'steps' => $steps
            ];
        } elseif ($delta == 0.0) {
            $x = -$b / (2 * $a);
            $steps[] = "Δ = 0: A equação possui uma raiz real única (raízes iguais).";
            $steps[] = "x = -b / 2a";
            $steps[] = "x = -({$b}) / (2 * {$a})";
            $steps[] = "x = {$x}";

            return [
                'type' => 'real_unique',
                'a' => $a,
                'b' => $b,
                'c' => $c,
                'delta' => $delta,
                'roots' => [$x],
                'steps' => $steps
            ];
        } else {
            // Delta negativo - raízes complexas conjugadas
            $realPart = -$b / (2 * $a);
            $imaginaryPart = sqrt(-$delta) / (2 * $a);

            $x1_str = sprintf("%.4f + %.4fi", $realPart, abs($imaginaryPart));
            $x2_str = sprintf("%.4f - %.4fi", $realPart, abs($imaginaryPart));

            $steps[] = "Δ < 0: A equação não possui raízes reais, apenas raízes complexas.";
            $steps[] = "x = (-b ± i√-Δ) / 2a";
            $steps[] = "Parte real = -b / 2a = -({$b}) / (2 * {$a}) = {$realPart}";
            $steps[] = "Parte imaginária = √-Δ / 2a = √" . (-$delta) . " / (2 * {$a}) = " . abs($imaginaryPart);
            $steps[] = "x1 = {$x1_str}";
            $steps[] = "x2 = {$x2_str}";

            return [
                'type' => 'complex',
                'a' => $a,
                'b' => $b,
                'c' => $c,
                'delta' => $delta,
                'roots' => [$x1_str, $x2_str],
                'steps' => $steps
            ];
        }
    }

    /**
     * Tenta ler uma string de equação (ex: x^2 - 5x + 6 = 0) e extrai a, b, c.
     *
     * @param string $equation
     * @return array [a, b, c]
     * @throws Exception
     */
    public function parseString(string $equation): array
    {
        // Normalização preliminar
        $eq = str_replace([' ', ',', '²', 'x*x'], ['', '.', '^2', 'x^2'], strtolower($equation));
        
        // Remove "=0" se presente
        if (str_contains($eq, '=')) {
            $parts = explode('=', $eq);
            $eq = $parts[0];
        }

        $a = 0.0;
        $b = 0.0;
        $c = 0.0;

        // Expressão regular fantástica para encontrar termos: [+-]?[coef]?x^2, [+-]?[coef]?x, ou [+-]?[const]
        preg_match_all('/([+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)?)(x\^2|x)?/', $eq, $matches, PREG_SET_ORDER);

        $hasTerms = false;
        foreach ($matches as $match) {
            if (empty($match[0])) {
                continue;
            }
            $hasTerms = true;
            $coefStr = $match[1];
            $var = $match[2] ?? '';

            // Tratamento de coeficientes implícitos
            if ($coefStr === '' || $coefStr === '+') {
                $coef = 1.0;
            } elseif ($coefStr === '-') {
                $coef = -1.0;
            } else {
                $coef = (float)$coefStr;
            }

            if ($var === 'x^2') {
                $a += $coef;
            } elseif ($var === 'x') {
                $b += $coef;
            } else {
                $c += $coef;
            }
        }

        if (!$hasTerms || ($a == 0.0 && $b == 0.0 && $c == 0.0)) {
            throw new Exception("Falha ao analisar a estrutura da equação de 2º grau.");
        }

        return [$a, $b, $c];
    }
}
