<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalcularRequest;
use App\Repositories\HistoricoRepository;
use App\Services\CalculadoraService;
use DivisionByZeroError;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

/**
 * CalculadoraController
 *
 * Responsabilidade única: receber a requisição HTTP, delegar ao Service
 * e ao Repository, e devolver a resposta JSON adequada.
 *
 * NÃO contém lógica de cálculo nem acesso direto ao banco.
 */
class CalculadoraController extends Controller
{
    public function __construct(
        private readonly CalculadoraService   $calculadoraService,
        private readonly HistoricoRepository  $historicoRepository,
    ) {}

    // ─── POST /api/calcular ───────────────────────────────────────────────

    /**
     * Avalia a expressão, persiste no histórico e retorna o resultado.
     */
    public function calcular(CalcularRequest $request): JsonResponse
    {
        $expressao = $request->validated()['expressao'];

        try {
            $resultado = $this->calculadoraService->avaliar($expressao);

            $historico = $this->historicoRepository->salvar($expressao, $resultado);

            return response()->json([
                'expressao' => $historico->expressao,
                'resultado' => $historico->resultado,
                'criado_em' => $historico->criado_em->toIso8601String(),
            ], 200);

        } catch (DivisionByZeroError $e) {
            $this->historicoRepository->salvar($expressao, 'Erro: ' . $e->getMessage());
            return response()->json([
                'erro' => $e->getMessage(),
            ], 422);

        } catch (InvalidArgumentException $e) {
            $this->historicoRepository->salvar($expressao, 'Erro: ' . $e->getMessage());
            return response()->json([
                'erro' => $e->getMessage(),
            ], 400);
        }
    }

    // ─── GET /api/historico ───────────────────────────────────────────────

    /**
     * Retorna a lista completa de cálculos realizados.
     */
    public function historico(): JsonResponse
    {
        $registros = $this->historicoRepository->listarTodos();

        return response()->json(
            $registros->map(fn($h) => [
                'id'        => $h->id,
                'expressao' => $h->expressao,
                'resultado' => $h->resultado,
                'criado_em' => $h->criado_em->toIso8601String(),
            ])
        );
    }
}