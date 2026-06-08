<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CalculatorService;

class CalculatorController extends Controller
{
    public function calculate(Request $request)
    {
        $expression = $request->input('expression');

        if (!$expression) {
            return response()->json([
                'error' => 'Expressão não informada'
            ], 400);
        }

        try {
            $service = new CalculatorService();
            $result = $service->evaluate($expression);

            return response()->json([
                'expression' => $expression,
                'result' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }
}