<?php

namespace App\Services;

use Exception;

class CalculadoraService
{
    public function avaliar(string $expressao): string
    {
        $expressao = trim($expressao);

        if ($expressao === '') {
            throw new Exception("Expressão inválida ou incompleta", 400);
        }

        try {
            // 1. Processamento de Equação do 2º grau: eq2g(a,b,c)
            if (preg_match('/^eq2g\(([^,]+),([^,]+),([^)]+)\)$/', $expressao, $matches)) {
                return $this->resolverEquacaoSegundoGrau((float)$matches[1], (float)$matches[2], (float)$matches[3]);
            }

            // 2. Pré-processamento de funções específicas
            $expressao = $this->processarFuncoesEspeciais($expressao);

            // 3. Avaliação matemática segura e higienizada da string restante
            return $this->executarCalculoMatematico($expressao);

        } catch (Exception $e) {
            $codigo = ($e->getCode() === 422 || $e->getCode() === 400) ? $e->getCode() : 400;
            throw new Exception($e->getMessage(), $codigo);
        }
    }

    private function processarFuncoesEspeciais(string $expr): string
    {
        // Substitui notação de potência ^ por pow
        $expr = preg_replace('/([0-9.]+|\([^)]+\))\s*\^\s*([0-9.]+|\([^)]+\))/', 'pow($1,$2)', $expr);

        // Processa Fatorial recursivamente de trás para frente se houver notação fat(x) ou x!
        while (preg_match('/fat\(([^)]+)\)/', $expr, $matches) || preg_match('/([0-9.]+)!/', $expr, $matches)) {
            $termoCompleto = $matches[0];
            $valorInterno = $matches[1];
            $resultadoFat = $this->fatorial((float)$this->executarCalculoMatematico($valorInterno));
            $expr = str_replace($termoCompleto, (string)$resultadoFat, $expr);
        }

        // Processa raiz quadrada: sqrt(x)
        while (preg_match('/sqrt\(([^)]+)\)/', $expr, $matches)) {
            $valor = (float)$this->executarCalculoMatematico($matches[1]);
            if ($valor < 0) {
                throw new Exception("Expressão inválida ou incompleta", 400);
            }
            $expr = str_replace($matches[0], (string)sqrt($valor), $expr);
        }

        // Processa logaritmo base 10: log(x)
        while (preg_match('/log\(([^)]+)\)/', $expr, $matches)) {
            $valor = (float)$this->executarCalculoMatematico($matches[1]);
            if ($valor <= 0) {
                throw new Exception("Expressão inválida ou incompleta", 400);
            }
            $expr = str_replace($matches[0], (string)log10($valor), $expr);
        }

        // Processa logaritmo natural: ln(x)
        while (preg_match('/ln\(([^)]+)\)/', $expr, $matches)) {
            $valor = (float)$this->executarCalculoMatematico($matches[1]);
            if ($valor <= 0) {
                throw new Exception("Expressão inválida ou incompleta", 400);
            }
            $expr = str_replace($matches[0], (string)log($valor), $expr);
        }

        return $expr;
    }

    private function fatorial(float $n): int
    {
        if ($n < 0 || floor($n) != $n) {
            throw new Exception("Fatorial de número negativo ou não-inteiro", 400);
        }
        $intN = (int)$n;
        $resultado = 1;
        for ($i = 2; $i <= $intN; $i++) {
            $resultado *= $i;
        }
        return $resultado;
    }

    private function resolverEquacaoSegundoGrau(float $a, float $b, float $c): string
    {
        if ($a == 0) {
            throw new Exception("Expressão inválida ou incompleta", 400);
        }
        $delta = ($b * $b) - (4 * $a * $c);
        if ($delta < 0) {
            return "Sem raízes reais";
        }
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        
        if ($delta == 0) {
            return "x = " . $x1;
        }
        return "x1 = " . $x1 . "; x2 = " . $x2;
    }

    private function executarCalculoMatematico(string $expr): string
    {
        // Remove espaços extras e valida caracteres permitidos para prevenção de execução arbitrária
        $expr = str_replace(' ', '', $expr);
        if ($expr === '') return '0';

        if (!preg_match('/^[0-9.+\-*\/() solid #ccc');
    background: #fff;
    cursor: pointer;
    font-size: 0.95rem;
    transition: background 0.2s;
}

.item-historico:hover {
    background: #e9ecef;
}

.hist-expr {
    font-weight: bold;
    color: #495057;
}

.hist-res {
    color: #0d6efd;
    text-align: right;
}