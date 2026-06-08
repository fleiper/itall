<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MathEvaluator;
use App\Services\QuadraticSolver;
use Exception;

class CalculatorController extends Controller
{
    protected MathEvaluator $evaluator;
    protected QuadraticSolver $quadraticSolver;

    public function __construct(MathEvaluator $evaluator, QuadraticSolver $quadraticSolver)
    {
        $this->evaluator = $evaluator;
        $this->quadraticSolver = $quadraticSolver;
    }

    public function calculate(Request $request)
    {
        try {
            // Caso 1: Entrada direta dos coeficientes a, b, c
            if ($request->has('is_quadratic') && $request->input('is_quadratic')) {
                $request->validate([
                    'a' => 'required|numeric',
                    'b' => 'required|numeric',
                    'c' => 'required|numeric',
                ]);

                $a = (float) $request->input('a');
                $b = (float) $request->input('b');
                $c = (float) $request->input('c');

                $solution = $this->quadraticSolver->solve($a, $b, $c);

                return response()->json([
                    'success' => true,
                    'type' => 'quadratic',
                    'result' => $solution['roots'],
                    'details' => $solution
                ]);
            }

            // Caso 2: Expressão ou Equação via String
            $request->validate([
                'expression' => 'required|string',
            ]);

            $expr = trim($request->input('expression'));

            // Detectar se a string é uma equação de segundo grau (contém 'x')
            if (preg_match('/[xX]/', $expr)) {
                try {
                    [$a, $b, $c] = $this->quadraticSolver->parseString($expr);
                    $solution = $this->quadraticSolver->solve($a, $b, $c);

                    return response()->json([
                        'success' => true,
                        'type' => 'quadratic',
                        'result' => $solution['roots'],
                        'details' => $solution
                    ]);
                } catch (Exception $e) {
                    throw new Exception("Expressão contém 'x', mas não pôde ser interpretada como uma Equação de 2º grau válida. Exemplo: x^2 - 5x + 6 = 0. Detalhe: " . $e->getMessage());
                }
            }

            // Caso 3: Expressão científica padrão
            $result = $this->evaluator->evaluate($expr);

            return response()->json([
                'success' => true,
                'type' => 'scientific',
                'result' => $result,
                'details' => [
                    'expression' => $expr
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
