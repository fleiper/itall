<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalculatorController extends Controller
{
    /**
     * Avalia uma expressão matemática completa.
     *
     * POST /api/calculate
     * Body: { "expression": "log(100) + sqrt(25)" }
     */
    public function calculate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'expression' => ['required', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error'   => 'Expressão inválida ou ausente.',
                'details' => $validator->errors(),
            ], 422);
        }

        $expression = trim($request->input('expression'));

        try {
            $result = $this->evaluate($expression);

            return response()->json([
                'success'    => true,
                'expression' => $expression,
                'result'     => $result,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Resolve equação de segundo grau: ax² + bx + c = 0
     *
     * POST /api/quadratic
     * Body: { "a": 1, "b": -5, "c": 6 }
     */
    public function quadratic(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'a' => ['required', 'numeric'],
            'b' => ['required', 'numeric'],
            'c' => ['required', 'numeric'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error'   => 'Parâmetros a, b e c são obrigatórios e numéricos.',
                'details' => $validator->errors(),
            ], 422);
        }

        $a = (float) $request->input('a');
        $b = (float) $request->input('b');
        $c = (float) $request->input('c');

        if ($a === 0.0) {
            return response()->json([
                'success' => false,
                'error'   => 'O coeficiente "a" não pode ser zero numa equação de segundo grau.',
            ], 400);
        }

        $discriminant = ($b ** 2) - (4 * $a * $c);

        if ($discriminant > 0) {
            $x1 = (-$b + sqrt($discriminant)) / (2 * $a);
            $x2 = (-$b - sqrt($discriminant)) / (2 * $a);

            return response()->json([
                'success'      => true,
                'discriminant' => $discriminant,
                'roots'        => 'two_real',
                'x1'           => round($x1, 10),
                'x2'           => round($x2, 10),
                'expression'   => "{$a}x² + {$b}x + {$c} = 0",
            ]);
        }

        if ($discriminant === 0.0) {
            $x = -$b / (2 * $a);

            return response()->json([
                'success'      => true,
                'discriminant' => $discriminant,
                'roots'        => 'one_real',
                'x1'           => round($x, 10),
                'x2'           => round($x, 10),
                'expression'   => "{$a}x² + {$b}x + {$c} = 0",
            ]);
        }

        // Raízes complexas
        $realPart      = -$b / (2 * $a);
        $imaginaryPart = sqrt(abs($discriminant)) / (2 * $a);

        return response()->json([
            'success'        => true,
            'discriminant'   => $discriminant,
            'roots'          => 'complex',
            'x1'             => "{$realPart} + {$imaginaryPart}i",
            'x2'             => "{$realPart} - {$imaginaryPart}i",
            'expression'     => "{$a}x² + {$b}x + {$c} = 0",
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // MOTOR DE AVALIAÇÃO SEGURO
    // ─────────────────────────────────────────────────────────────

    /**
     * Avalia a expressão de forma segura, sem eval().
     * Substitui funções matemáticas por PHP nativo e usa
     * um parser de tokens para calcular o resultado.
     */
    private function evaluate(string $expression): float|int
    {
        // 1) Sanitizar: permite apenas caracteres matemáticos seguros
        if (preg_match('/[^0-9+\-*\/().,%e\s]/', $expression)) {
            // Verificar se há funções válidas antes de rejeitar
            $cleanedForCheck = preg_replace('/\b(log10|log2|log|ln|sqrt|abs|sin|cos|tan|asin|acos|atan|ceil|floor|round|pi|exp|pow)\b/', '', $expression);
            if (preg_match('/[^0-9+\-*\/().,%e\s,]/', $cleanedForCheck)) {
                throw new \InvalidArgumentException('Expressão contém caracteres não permitidos.');
            }
        }

        // 2) Substituir constantes
        $expr = $this->replaceConstants($expression);

        // 3) Substituir funções matemáticas antes do parse
        $expr = $this->replaceFunctions($expr);

        // 4) Validar parênteses balanceados
        $this->validateParentheses($expr);

        // 5) Calcular via parser recursivo
        $tokens = $this->tokenize($expr);
        $pos    = 0;
        $result = $this->parseExpression($tokens, $pos);

        if (!is_finite($result)) {
            throw new \DivisionByZeroError('Resultado indefinido (divisão por zero ou overflow).');
        }

        return $result;
    }

    /** Substitui PI e E por seus valores numéricos */
    private function replaceConstants(string $expr): string
    {
        $expr = preg_replace('/\bPI\b/i', M_PI, $expr);
        $expr = preg_replace('/(?<![a-zA-Z])e(?![0-9a-zA-Z(])/i', M_E, $expr);
        return $expr;
    }

    /**
     * Substitui funções como log(x), sqrt(x), sin(x)... pelos resultados
     * avaliados recursivamente de dentro para fora.
     */
    private function replaceFunctions(string $expr): string
    {
        $functions = [
            'log10', 'log2', 'log', 'ln',
            'sqrt', 'abs',
            'sin', 'cos', 'tan',
            'asin', 'acos', 'atan',
            'ceil', 'floor', 'round',
            'exp',
        ];

        // Processar funções da mais específica para a menos específica
        $maxIterations = 20;
        $iteration     = 0;

        while ($iteration++ < $maxIterations) {
            $found = false;

            foreach ($functions as $func) {
                $pattern = '/\b' . preg_quote($func, '/') . '\s*\(/i';

                if (preg_match($pattern, $expr)) {
                    $expr  = $this->expandFunction($expr, $func);
                    $found = true;
                }
            }

            if (!$found) {
                break;
            }
        }

        // pow(x, y) separado pois tem 2 argumentos
        $expr = $this->expandPow($expr);

        return $expr;
    }

    /**
     * Expande a primeira ocorrência de func(...) calculando seu valor.
     */
    private function expandFunction(string $expr, string $func): string
    {
        $pattern = '/\b' . preg_quote($func, '/') . '\s*\(([^()]*)\)/i';

        return preg_replace_callback($pattern, function ($matches) use ($func) {
            $inner = trim($matches[1]);

            // Avaliar o argumento interno recursivamente
            $arg = $this->evaluate($inner);

            return match (strtolower($func)) {
                'log10' => log10($arg),
                'log2'  => log($arg, 2),
                'log'   => log10($arg),        // log sem base = log10
                'ln'    => log($arg),           // logaritmo natural
                'sqrt'  => sqrt($arg),
                'abs'   => abs($arg),
                'sin'   => sin(deg2rad($arg)),
                'cos'   => cos(deg2rad($arg)),
                'tan'   => tan(deg2rad($arg)),
                'asin'  => rad2deg(asin($arg)),
                'acos'  => rad2deg(acos($arg)),
                'atan'  => rad2deg(atan($arg)),
                'ceil'  => ceil($arg),
                'floor' => floor($arg),
                'round' => round($arg),
                'exp'   => exp($arg),
                default => throw new \InvalidArgumentException("Função desconhecida: {$func}"),
            };
        }, $expr, 1) ?? $expr;
    }

    /** Expande pow(base, exp) */
    private function expandPow(string $expr): string
    {
        $pattern = '/\bpow\s*\(([^,()]+),([^()]+)\)/i';

        return preg_replace_callback($pattern, function ($matches) {
            $base     = $this->evaluate(trim($matches[1]));
            $exponent = $this->evaluate(trim($matches[2]));
            return pow($base, $exponent);
        }, $expr) ?? $expr;
    }

    /** Garante que os parênteses estão balanceados */
    private function validateParentheses(string $expr): void
    {
        $count = 0;
        foreach (str_split($expr) as $char) {
            if ($char === '(') {
                $count++;
            } elseif ($char === ')') {
                $count--;
            }
            if ($count < 0) {
                throw new \InvalidArgumentException('Parênteses não balanceados na expressão.');
            }
        }
        if ($count !== 0) {
            throw new \InvalidArgumentException('Parênteses não fechados na expressão.');
        }
    }

    // ─────────────────────────────────────────────────────────────
    // TOKENIZER + PARSER RECURSIVO DESCENDENTE
    // ─────────────────────────────────────────────────────────────

    /** Transforma a string em array de tokens */
    private function tokenize(string $expr): array
    {
        $expr   = str_replace(' ', '', $expr);
        $tokens = [];
        $i      = 0;
        $len    = strlen($expr);

        while ($i < $len) {
            $char = $expr[$i];

            // Número (incluindo decimais e notação científica)
            if (is_numeric($char) || $char === '.') {
                $num = '';
                while ($i < $len && (is_numeric($expr[$i]) || $expr[$i] === '.' || strtolower($expr[$i]) === 'e' || ($expr[$i] === '-' && $i > 0 && strtolower($expr[$i - 1]) === 'e'))) {
                    $num .= $expr[$i++];
                }
                $tokens[] = ['type' => 'number', 'value' => (float) $num];
                continue;
            }

            // Operadores e parênteses
            if (in_array($char, ['+', '-', '*', '/', '^', '(', ')'], true)) {
                $tokens[] = ['type' => 'op', 'value' => $char];
                $i++;
                continue;
            }

            // Porcentagem
            if ($char === '%') {
                $tokens[] = ['type' => 'op', 'value' => '%'];
                $i++;
                continue;
            }

            $i++;
        }

        return $tokens;
    }

    /** Regra: expression → term (('+' | '-') term)* */
    private function parseExpression(array &$tokens, int &$pos): float
    {
        $left = $this->parseTerm($tokens, $pos);

        while ($pos < count($tokens) && in_array($tokens[$pos]['value'], ['+', '-'], true) && $tokens[$pos]['type'] === 'op') {
            $op = $tokens[$pos]['value'];
            $pos++;
            $right = $this->parseTerm($tokens, $pos);
            $left  = $op === '+' ? $left + $right : $left - $right;
        }

        return $left;
    }

    /** Regra: term → power (('*' | '/' | '%') power)* */
    private function parseTerm(array &$tokens, int &$pos): float
    {
        $left = $this->parsePower($tokens, $pos);

        while ($pos < count($tokens) && in_array($tokens[$pos]['value'], ['*', '/', '%'], true) && $tokens[$pos]['type'] === 'op') {
            $op = $tokens[$pos]['value'];
            $pos++;
            $right = $this->parsePower($tokens, $pos);

            if ($op === '/' && $right == 0) {
                throw new \DivisionByZeroError('Divisão por zero.');
            }

            $left = match ($op) {
                '*' => $left * $right,
                '/' => $left / $right,
                '%' => fmod($left, $right),
            };
        }

        return $left;
    }

    /** Regra: power → unary ('^' unary)* */
    private function parsePower(array &$tokens, int &$pos): float
    {
        $base = $this->parseUnary($tokens, $pos);

        while ($pos < count($tokens) && $tokens[$pos]['value'] === '^' && $tokens[$pos]['type'] === 'op') {
            $pos++;
            $exp  = $this->parseUnary($tokens, $pos);
            $base = pow($base, $exp);
        }

        return $base;
    }

    /** Regra: unary → ('-')? primary */
    private function parseUnary(array &$tokens, int &$pos): float
    {
        if ($pos < count($tokens) && $tokens[$pos]['value'] === '-' && $tokens[$pos]['type'] === 'op') {
            $pos++;
            return -$this->parsePrimary($tokens, $pos);
        }
        if ($pos < count($tokens) && $tokens[$pos]['value'] === '+' && $tokens[$pos]['type'] === 'op') {
            $pos++;
        }
        return $this->parsePrimary($tokens, $pos);
    }

    /** Regra: primary → number | '(' expression ')' */
    private function parsePrimary(array &$tokens, int &$pos): float
    {
        if ($pos >= count($tokens)) {
            throw new \InvalidArgumentException('Expressão incompleta.');
        }

        $token = $tokens[$pos];

        if ($token['type'] === 'number') {
            $pos++;
            return (float) $token['value'];
        }

        if ($token['type'] === 'op' && $token['value'] === '(') {
            $pos++;
            $value = $this->parseExpression($tokens, $pos);

            if ($pos >= count($tokens) || $tokens[$pos]['value'] !== ')') {
                throw new \InvalidArgumentException('Parêntese de fechamento ausente.');
            }
            $pos++;
            return $value;
        }

        throw new \InvalidArgumentException("Token inesperado: {$token['value']}");
    }
}