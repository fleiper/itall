<?php

namespace App\Services;

use InvalidArgumentException;
use DivisionByZeroError;

/**
 * CalculadoraService
 *
 * Responsável por TODA a lógica de parsing e avaliação de expressões.
 * Não conhece HTTP, banco de dados ou formatação de resposta.
 *
 * Operações suportadas:
 *   - Básicas         : +  -  *  /
 *   - Potência        : pow(base, exp)  |  base^exp
 *   - Raiz quadrada   : sqrt(x)
 *   - Logaritmo base 10: log(x)
 *   - Logaritmo natural : ln(x)
 *   - Fatorial        : fat(n)  |  n!
 *   - Equação 2º grau : quad(a,b,c)
 */
class CalculadoraService
{
    // ─── Ponto de entrada público ─────────────────────────────────────────

    /**
     * Avalia uma expressão e retorna o resultado como string.
     *
     * @param  string $expressao
     * @return string
     * @throws InvalidArgumentException  expressão inválida ou domínio matemático violado
     * @throws DivisionByZeroError       divisão por zero
     */
    public function avaliar(string $expressao): string
    {
        $expressao = trim($expressao);

        if ($expressao === '') {
            throw new InvalidArgumentException('Expressão não pode ser vazia.');
        }

        // ── Equação de 2º grau ──────────────────────────────────────────
        if (preg_match('/^quad\s*\((.+)\)$/i', $expressao, $m)) {
            return $this->resolverQuadratica($m[1]);
        }

        // ── Pré-processamento: notações alternativas ─────────────────────
        $expressao = $this->preprocessar($expressao);

        // ── Avaliação segura ─────────────────────────────────────────────
        $resultado = $this->avaliarExpressao($expressao);

        return $this->formatarNumero($resultado);
    }

    // ─── Pré-processamento ────────────────────────────────────────────────

    /**
     * Converte notações alternativas para chamadas de função internas:
     *   n^m   → pow(n,m)
     *   n!    → fat(n)
     */
    private function preprocessar(string $expr): string
    {
        // Potência com ^ : substitui base^exp por pow(base,exp)
        // Captura números (com ou sem decimais) e parênteses balanceados
        $expr = preg_replace_callback(
            '/(\d+(?:\.\d+)?|\))\s*\^\s*(\d+(?:\.\d+)?|\()/',
            fn($m) => 'pow(' . $m[1] . ',' . $m[2] . ')',
            $expr
        );

        // Fatorial com ! : n! → fat(n)
        $expr = preg_replace_callback(
            '/(\d+(?:\.\d+)?)\s*!/',
            fn($m) => 'fat(' . $m[1] . ')',
            $expr
        );

        return $expr;
    }

    // ─── Avaliador de expressão ───────────────────────────────────────────

    /**
     * Avalia a expressão usando tokenização + avaliação recursiva (shunting-yard).
     * NÃO usa eval().
     */
    private function avaliarExpressao(string $expr): float|int
    {
        $tokens = $this->tokenizar($expr);
        $output = [];   // fila de saída (notação pós-fixa)
        $ops    = [];   // pilha de operadores

        $precedencia = ['+' => 1, '-' => 1, '*' => 2, '/' => 2];
        $funcoes     = ['sqrt', 'log', 'ln', 'fat', 'pow'];

        $i = 0;
        while ($i < count($tokens)) {
            $t = $tokens[$i];

            if (is_numeric($t)) {
                $output[] = (float) $t;

            } elseif (in_array(strtolower($t), $funcoes, true)) {
                $ops[] = strtolower($t);

            } elseif ($t === ',') {
                while (!empty($ops) && end($ops) !== '(') {
                    $output[] = array_pop($ops);
                }

            } elseif (isset($precedencia[$t])) {
                // Trata menos unário: se token anterior não existe ou é operador/'('
                if ($t === '-' && ($i === 0 || in_array($tokens[$i - 1], array_keys($precedencia), true) || $tokens[$i - 1] === '(')) {
                    $output[] = 0.0; // adiciona 0 para subtração unária
                }
                while (
                    !empty($ops)
                    && isset($precedencia[end($ops)])
                    && $precedencia[end($ops)] >= $precedencia[$t]
                ) {
                    $output[] = array_pop($ops);
                }
                $ops[] = $t;

            } elseif ($t === '(') {
                $ops[] = $t;

            } elseif ($t === ')') {
                while (!empty($ops) && end($ops) !== '(') {
                    $output[] = array_pop($ops);
                }
                if (empty($ops)) {
                    throw new InvalidArgumentException('Parênteses desbalanceados na expressão.');
                }
                array_pop($ops); // remove '('
                if (!empty($ops) && in_array(end($ops), $funcoes, true)) {
                    $output[] = array_pop($ops);
                }

            } else {
                throw new InvalidArgumentException("Token inválido na expressão: '{$t}'.");
            }

            $i++;
        }

        while (!empty($ops)) {
            $op = array_pop($ops);
            if ($op === '(' || $op === ')') {
                throw new InvalidArgumentException('Parênteses desbalanceados na expressão.');
            }
            $output[] = $op;
        }

        return $this->avaliarPosFixa($output);
    }

    /**
     * Tokeniza a string em números, operadores, funções e delimitadores.
     */
    private function tokenizar(string $expr): array
    {
        $tokens  = [];
        $tamanho = strlen($expr);
        $i       = 0;

        while ($i < $tamanho) {
            $c = $expr[$i];

            if ($c === ' ') { $i++; continue; }

            // Número (inteiro ou decimal)
            if (ctype_digit($c) || $c === '.') {
                $num = '';
                while ($i < $tamanho && (ctype_digit($expr[$i]) || $expr[$i] === '.')) {
                    $num .= $expr[$i++];
                }
                $tokens[] = $num;
                continue;
            }

            // Identificador (função)
            if (ctype_alpha($c)) {
                $nome = '';
                while ($i < $tamanho && ctype_alpha($expr[$i])) {
                    $nome .= $expr[$i++];
                }
                $tokens[] = strtolower($nome);
                continue;
            }

            // Operadores e delimitadores
            if (in_array($c, ['+', '-', '*', '/', '(', ')', ','], true)) {
                $tokens[] = $c;
                $i++;
                continue;
            }

            throw new InvalidArgumentException("Caractere inválido na expressão: '{$c}'.");
        }

        return $tokens;
    }

    /**
     * Avalia pilha em notação pós-fixa (RPN).
     */
    private function avaliarPosFixa(array $tokens): float|int
    {
        $pilha = [];

        foreach ($tokens as $t) {
            if (is_float($t)) {
                $pilha[] = $t;
                continue;
            }

            switch ($t) {
                case '+':
                    [$b, $a] = [$this->pop($pilha), $this->pop($pilha)];
                    $pilha[] = $a + $b;
                    break;
                case '-':
                    [$b, $a] = [$this->pop($pilha), $this->pop($pilha)];
                    $pilha[] = $a - $b;
                    break;
                case '*':
                    [$b, $a] = [$this->pop($pilha), $this->pop($pilha)];
                    $pilha[] = $a * $b;
                    break;
                case '/':
                    [$b, $a] = [$this->pop($pilha), $this->pop($pilha)];
                    if ($b == 0) {
                        throw new DivisionByZeroError('Divisão por zero não é permitida.');
                    }
                    $pilha[] = $a / $b;
                    break;
                case 'sqrt':
                    $a = $this->pop($pilha);
                    if ($a < 0) {
                        throw new InvalidArgumentException('sqrt() não aceita números negativos.');
                    }
                    $pilha[] = sqrt($a);
                    break;
                case 'log':
                    $a = $this->pop($pilha);
                    if ($a <= 0) {
                        throw new InvalidArgumentException('log() requer argumento maior que zero.');
                    }
                    $pilha[] = log10($a);
                    break;
                case 'ln':
                    $a = $this->pop($pilha);
                    if ($a <= 0) {
                        throw new InvalidArgumentException('ln() requer argumento maior que zero.');
                    }
                    $pilha[] = log($a);
                    break;
                case 'fat':
                    $a = $this->pop($pilha);
                    $pilha[] = $this->calcularFatorial($a);
                    break;
                case 'pow':
                    [$exp, $base] = [$this->pop($pilha), $this->pop($pilha)];
                    $pilha[] = pow($base, $exp);
                    break;
                default:
                    throw new InvalidArgumentException("Operador desconhecido: '{$t}'.");
            }
        }

        if (count($pilha) !== 1) {
            throw new InvalidArgumentException('Expressão incompleta ou malformada.');
        }

        return array_pop($pilha);
    }

    private function pop(array &$pilha): float|int
    {
        if (empty($pilha)) {
            throw new InvalidArgumentException('Expressão incompleta ou malformada.');
        }
        return array_pop($pilha);
    }

    // ─── Funções matemáticas especiais ────────────────────────────────────

    /**
     * Calcula n! para inteiros não-negativos (até n=170 para evitar overflow).
     */
    private function calcularFatorial(float $n): float
    {
        if ($n < 0) {
            throw new InvalidArgumentException('Fatorial não é definido para números negativos.');
        }
        if (floor($n) !== $n) {
            throw new InvalidArgumentException('Fatorial só é definido para números inteiros.');
        }
        if ($n > 170) {
            throw new InvalidArgumentException('Fatorial: número muito grande (máximo 170).');
        }

        $resultado = 1.0;
        for ($i = 2; $i <= (int) $n; $i++) {
            $resultado *= $i;
        }
        return $resultado;
    }

    /**
     * Resolve equação de 2º grau ax² + bx + c = 0.
     * Recebe string "a,b,c" e retorna raízes reais ou mensagem.
     */
    private function resolverQuadratica(string $coeficientes): string
    {
        $partes = array_map('trim', explode(',', $coeficientes));

        if (count($partes) !== 3) {
            throw new InvalidArgumentException('quad() requer exatamente 3 coeficientes: quad(a,b,c).');
        }

        foreach ($partes as $p) {
            if (!is_numeric($p)) {
                throw new InvalidArgumentException("Coeficiente inválido em quad(): '{$p}'.");
            }
        }

        [$a, $b, $c] = array_map('floatval', $partes);

        if ($a == 0) {
            throw new InvalidArgumentException('Coeficiente "a" não pode ser zero em equação de 2º grau.');
        }

        $delta = ($b ** 2) - (4 * $a * $c);

        if ($delta < 0) {
            return 'Sem raízes reais (Δ = ' . $this->formatarNumero($delta) . ')';
        }

        $x1 = (-$b + sqrt($delta)) / (2 * $a);

        if ($delta === 0.0) {
            return 'x = ' . $this->formatarNumero($x1) . ' (raiz dupla)';
        }

        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        return 'x1 = ' . $this->formatarNumero($x1) . ' | x2 = ' . $this->formatarNumero($x2);
    }

    // ─── Formatação ───────────────────────────────────────────────────────

    /**
     * Converte float para string removendo zeros decimais desnecessários.
     */
    private function formatarNumero(float|int $numero): string
    {
        // Se é inteiro exato, exibe sem decimais
        if (is_float($numero) && floor($numero) === $numero && abs($numero) < 1e15) {
            return number_format($numero, 0, '.', '');
        }
        // Remove trailing zeros
        return rtrim(rtrim(number_format($numero, 10, '.', ''), '0'), '.');
    }
}