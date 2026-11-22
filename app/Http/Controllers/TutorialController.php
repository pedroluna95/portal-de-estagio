<?php

namespace App\Http\Controllers;

use App\Models\TutorialProgresso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TutorialController extends Controller
{
    /**
     * Exibe a trilha interativa do tutorial.
     */
    public function index(Request $request): View
    {
        $usuarioId = $request->session()->get('usuario_id');
        $concluidas = [];

        if ($usuarioId && Schema::hasTable('tutorial_progresso')) {
            try {
                $concluidas = TutorialProgresso::where('usuario_id', $usuarioId)
                    ->where('concluida', true)
                    ->pluck('etapa')
                    ->map(fn($v) => (int)$v)
                    ->toArray();
            } catch (\Throwable $e) {
                $concluidas = [];
            }
        }

        if (empty($concluidas)) {
            $concluidas = array_map('intval', $request->session()->get('tutorial_concluidas', []));
        }

        $etapaAtiva = $request->query('etapa');
        if ($etapaAtiva !== null && ((int)$etapaAtiva < 1 || (int)$etapaAtiva > 7)) {
            $etapaAtiva = null;
        }

        return view('aluno.tutorial', [
            'concluidas' => $concluidas,
            'etapaAtiva' => $etapaAtiva ? (int)$etapaAtiva : null,
            'isAutenticado' => (bool)$usuarioId,
        ]);
    }

    /**
     * Alterna ou define o status de conclusão de uma etapa.
     */
    public function toggleEtapa(Request $request, $etapa): JsonResponse
    {
        $etapaNum = (int)$etapa;
        if ($etapaNum < 1 || $etapaNum > 7) {
            return response()->json(['success' => false, 'message' => 'Etapa inválida.'], 422);
        }

        $usuarioId = $request->session()->get('usuario_id');
        $temParamConcluida = $request->has('concluida');
        $definirComo = $temParamConcluida ? $request->boolean('concluida') : null;

        if ($usuarioId && Schema::hasTable('tutorial_progresso')) {
            try {
                $progresso = TutorialProgresso::firstOrNew([
                    'usuario_id' => $usuarioId,
                    'etapa'      => $etapaNum,
                ]);

                $novoStatus = $definirComo !== null ? $definirComo : !($progresso->concluida ?? false);
                $progresso->concluida = $novoStatus;
                $progresso->save();

                $concluidas = TutorialProgresso::where('usuario_id', $usuarioId)
                    ->where('concluida', true)
                    ->pluck('etapa')
                    ->map(fn($v) => (int)$v)
                    ->toArray();
            } catch (\Throwable $e) {
                $usuarioId = null; // fallback para sessão
            }
        } else {
            $concluidas = array_map('intval', $request->session()->get('tutorial_concluidas', []));
            $estaConcluida = in_array($etapaNum, $concluidas, true);

            $novoStatus = $definirComo !== null ? $definirComo : !$estaConcluida;

            if ($novoStatus && !$estaConcluida) {
                $concluidas[] = $etapaNum;
            } elseif (!$novoStatus && $estaConcluida) {
                $concluidas = array_values(array_filter($concluidas, fn($item) => $item !== $etapaNum));
            }

            $request->session()->put('tutorial_concluidas', $concluidas);
        }

        return response()->json([
            'success'     => true,
            'etapa'       => $etapaNum,
            'concluida'   => in_array($etapaNum, $concluidas, true),
            'concluidas'  => $concluidas,
            'total'       => 7,
            'count'       => count($concluidas),
            'porcentagem' => (int) round((count($concluidas) / 7) * 100),
        ]);
    }
}
