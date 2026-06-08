<?php

namespace App\Services;

use Exception;

class MathEvaluator
{
    private string $expr;
    private int $pos = 0;

    /**
     * Avalia uma expressão matemática científica segura.
     *
     * @param string $expression
     * @return float
     * @throws Exception
     */
    public function evaluate(string $expression): float
    {
        // Limpar espaços e substituir vírgulas por pontos
        $expression = str_replace(',', '.', $expression);
        $expression = preg_replace('/\s+/', '', $expression);
        
        $this->expr = $expression;
        $this->pos = 0;
        
        if (empty($this->expr)) {
            throw new Exception("Expressão vazia.");
        }

        $result = $this->parseExpression();
        
        // Se sobrou algum caractere não consumido, há erro de sintaxe
        if ($this->pos < strlen($this->expr)) {
            throw new Exception("Caractere inesperado '" . $this->expr[$this->pos] . "' na posição " . $this->pos);
        }

        return $result;
    }

    private function peek(): ?string
    {
        return $this->pos < strlen($this->expr) ? $this->expr[$this->pos] : null;
    }

    private function getChar(): ?string
    {
        return $this->pos < strlen($this->expr) ? $this->expr[$this->pos++] : null;
    }

    private function parseExpression(): float
    {
        $result = $this->parseTerm();
        while (true) {
            $char = $this->peek();
            if ($char === '+') {
                $this->getChar();
                $result += $this->parseTerm();
            } elseif ($char === '-') {
                $this->getChar();
                $result -= $this->parseTerm();
            } else {
                break;
            }
        }
        return $result;
    }

    private function parseTerm(): float
    {
        $result = $this->parseFactor();
        while (true) {
            $char = $this->peek();
            if ($char === '*') {
                $this->getChar();
                $result *= $this->parseFactor();
            } elseif ($char === '/') {
                $this->getChar();
                $next = $this->parseFactor();
                if ($next == 0.0) {
                    throw new Exception("Divisão por zero.");
                }
                $result /= $next;
            } else {
                break;
            }
        }
        return $result;
    }

    private function parseFactor(): float
    {
        $result = $this->parseBase();
        
        // Suporte a potenciação com ^
        if ($this->peek() === '^') {
            $this->getChar();
            $exponent = $this->parseFactor(); // Associatividade à direita
            $result = pow($result, $exponent);
        }
        
        return $result;
    }

    private function parseBase(): float
    {
        $char = $this->peek();
        
        if ($char === null) {
            throw new Exception("Fim inesperado da expressão.");
        }
        
        // Operadores unários
        if ($char === '+') {
            $this->getChar();
            return $this->parseBase();
        }
        
        if ($char === '-') {
            $this->getChar();
            return -$this->parseBase();
        }
        
        // Parênteses
        if ($char === '(') {
            $this->getChar();
            $result = $this->parseExpression();
            if ($this->getChar() !== ')') {
                throw new Exception("Parêntese de fechamento ')' ausente.");
            }
            return $result;
        }
        
        // Funções ou constantes
        if (ctype_alpha($char)) {
            $name = '';
            while ($this->peek() !== null && ctype_alpha($this->peek())) {
                $name .= $this->getChar();
            }
            
            // Constantes conhecidas (ex: pi, e)
            if (strtolower($name) === 'pi') {
                return M_PI;
            }
            if (strtolower($name) === 'e') {
                return M_E;
            }
            
            if ($this->peek() !== '(') {
                throw new Exception("Esperado '(' após a função '$name'.");
            }
            
            $this->getChar(); // Consumir '('
            $arg = $this->parseExpression();
            
            if ($this->getChar() !== ')') {
                throw new Exception("Parêntese de fechamento ')' ausente para a função '$name'.");
            }
            
            return $this->evaluateFunction($name, $arg);
        }
        
        // Números
        if (ctype_digit($char) || $char === '.') {
            $numStr = '';
            while ($this->peek() !== null && (ctype_digit($this->peek()) || $this->peek() === '.' || strtolower($this->peek()) === 'e')) {
                $c = $this->getChar();
                $numStr .= $c;
                
                // Trata notação científica, ex: 1e-5 ou 2.5e+3
                if (strtolower($c) === 'e') {
                    if ($this->peek() === '+' || $this->peek() === '-') {
                        $numStr .= $this->getChar();
                    }
                }
            }
            if (!is_numeric($numStr)) {
                throw new Exception("Número inválido '$numStr'.");
            }
            return (float)$numStr;
        }
        
        throw new Exception("Caractere inválido '$char'.");
    }

    private function evaluateFunction(string $name, float $arg): float
    {
        switch (strtolower($name)) {
            case 'log':
                if ($arg <= 0) {
                    throw new Exception("Logaritmo exige argumento maior que zero.");
                }
                return log10($arg);
            case 'ln':
                if ($arg <= 0) {
                    throw new Exception("Logaritmo natural exige argumento maior que zero.");
                }
                return log($arg);
            case 'sqrt':
                if ($arg < 0) {
                    throw new Exception("Raiz quadrada não aceita valor negativo.");
                }
                return sqrt($arg);
            case 'sin':
                return sin($arg);
            case 'cos':
                return cos($arg);
            case 'tan':
                return tan($arg);
            default:
                throw new Exception("Função desconhecida '$name'.");
        }
    }
}
