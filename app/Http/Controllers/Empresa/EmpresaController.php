<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\EmpresasConveniadas;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    /**
     * Exibe a listagem pública/interna de empresas conveniadas com filtros ativos.
     */
    public function index(Request $request)
    {
        $busca  = trim((string) $request->query('busca', ''));
        $status = $request->query('status');
        $ordem  = $request->query('ordem', 'nome_asc');
        $uf     = $request->query('uf');
        $cidade = trim((string) $request->query('cidade', ''));

        $query = EmpresasConveniadas::query();

        if (! empty($busca)) {
            $query->busca($busca);
        }

        if ($status === 'vigente') {
            $query->vigentes();
        } elseif ($status === 'expirado') {
            $query->expirados();
        }

        if (! empty($uf)) {
            $query->porUf($uf);
        }

        if (! empty($cidade)) {
            $query->porCidade($cidade);
        }

        if ($ordem === 'nome_desc') {
            $query->orderBy('empresa', 'desc');
        } elseif ($ordem === 'vig_fim_asc') {
            $query->orderBy('vig_final', 'asc');
        } elseif ($ordem === 'recentes') {
            $query->orderBy('id', 'desc');
        } else {
            $query->orderBy('empresa', 'asc');
        }

        $empresas = $query->paginate(18)->withQueryString();

        $stats = [
            'total'    => EmpresasConveniadas::count(),
            'vigentes' => EmpresasConveniadas::vigentes()->count(),
            'expiradas'=> EmpresasConveniadas::expirados()->count(),
        ];

        // UFs disponíveis para filtro
        $ufsDisponiveis = EmpresasConveniadas::whereNotNull('uf')
            ->distinct()
            ->orderBy('uf')
            ->pluck('uf');

        // Cidades disponíveis para filtro (se houver UF selecionada, pode filtrar por ela ou listar todas com empresas)
        $cidadesQuery = EmpresasConveniadas::whereNotNull('municipio')
            ->where('municipio', '!=', '');

        if (! empty($uf)) {
            $cidadesQuery->where('uf', strtoupper(trim($uf)));
        }

        $cidadesDisponiveis = $cidadesQuery->distinct()
            ->orderBy('municipio')
            ->pluck('municipio');

        return view('empresas.index', [
            'empresas'           => $empresas,
            'stats'              => $stats,
            'busca'              => $busca,
            'status'             => $status,
            'ordem'              => $ordem,
            'uf'                 => $uf,
            'cidade'             => $cidade,
            'ufsDisponiveis'     => $ufsDisponiveis,
            'cidadesDisponiveis' => $cidadesDisponiveis,
        ]);
    }
}
