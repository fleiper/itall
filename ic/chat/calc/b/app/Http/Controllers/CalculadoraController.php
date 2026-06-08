<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\JsonResponse;
use App\Services\CalculatorService;
use App\Repositories\HistoricoRepository;
use App\Http\Requests\CalcularRequest;

class CalculadoraController extends Controller
{
    public function __construct(
        private CalculatorService $calculatorService,
        private HistoricoRepository $historicoRepository
    ) {}

    public function calcular(
        CalcularRequest $request
    ): JsonResponse {
        try {
            $expressao = $request->expressao;

            $resultado = $this->calculatorService
                ->calcular($expressao);

            $this->historicoRepository->salvar(
                $expressao,
                $resultado
            );

            return response()->json([
                'resultado' => $resultado
            ]);

        } catch (Exception $e) {

            return response()->json([
                'erro' => $e->getMessage()
            ], $e->getCode());
        }
    }

    public function historico(): JsonResponse
    {
        return response()->json(
            $this->historicoRepository->listar()
        );
    }
}