<?php

namespace App\Http\Controllers\Estagio;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Estagio;
use App\Models\Presenca;
use App\Models\Supervisor;
use App\Services\EstagioService;
use App\Services\FichaFrequenciaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EstagioController extends Controller
{
    public function __construct(private readonly EstagioService $estagioService) {}

    public function index(Request $request)
    {
        $usuario = $this->estagioService->usuarioAtual($request);

        if ($usuario->tipo === 'orientador') {
            $orientador = $this->estagioService->orientadorAtual($request);
            $estagios = $orientador->estagios()
                ->with([
                    'aluno',
                    'jornada',
                    'presencas' => fn ($query) => $query->where('modo', 'oficial'),
                    'orientador.usuario',
                    'supervisor.usuario',
                ])
                ->orderByDesc('created_at')
                ->get();
            $supervisores = Supervisor::with('usuario')->orderBy('empresa')->get();
            $alunosDisponiveis = Aluno::whereDoesntHave('estagios', function ($query) {
                $query->where('status', Estagio::STATUS_ATIVO)
                    ->whereDate('data_fim', '>=', today()->toDateString());
            })->orderBy('nome')->get();
            $metricas = $estagios->mapWithKeys(fn (Estagio $estagio) => [
                $estagio->id => $this->estagioService->metricas($estagio),
            ]);

            return view('estagios.index', [
                'papel' => 'orientador',
                'estagios' => $estagios,
                'alunosDisponiveis' => $alunosDisponiveis,
                'supervisores' => $supervisores,
                'metricas' => $metricas,
            ]);
        }

        if ($usuario->tipo === 'supervisor') {
            $supervisor = $this->estagioService->supervisorAtual($request);
            $estagios = $supervisor->estagios()
                ->with([
                    'aluno',
                    'orientador.usuario',
                    'supervisor.usuario',
                    'presencas' => fn ($query) => $query->where('modo', 'oficial'),
                ])
                ->orderByDesc('created_at')
                ->get();
            $frequenciasPendentes = $estagios->sum(fn (Estagio $estagio) =>
                $estagio->presencas->where('status', 'pendente')->count()
            );
            $estagio = $estagios->first(fn (Estagio $estagio) =>
                $this->estagioService->statusApresentacao($estagio) === Estagio::STATUS_ATIVO
            );

            return view('estagios.index', [
                'papel' => 'supervisor',
                'estagios' => $estagios,
                'frequenciasPendentes' => $frequenciasPendentes,
                'estagio' => $estagio,
                'metricas' => $estagio ? $this->estagioService->metricas($estagio) : [],
                'calendarioData' => $estagio ? $this->dadosCalendario($estagio) : null,
            ]);
        }

        $aluno = $this->estagioService->alunoAtual($request);
        $estagios = $aluno->estagios()
            ->with(['aluno', 'jornada', 'presencas', 'orientador.usuario', 'supervisor.usuario'])
            ->orderByDesc('created_at')
            ->get();
        $estagioAtivo = $estagios->first(fn (Estagio $estagio) =>
            $this->estagioService->statusApresentacao($estagio) === Estagio::STATUS_ATIVO
        );
        $metricas = $estagioAtivo
            ? $this->estagioService->metricas($estagioAtivo)
            : [];

        return view('estagios.index', [
            'papel' => 'aluno',
            'estagios' => $estagios,
            'estagio' => $estagioAtivo,
            'estagioAtivo' => $estagioAtivo,
            'metricas' => $metricas,
            'calendarioData' => $estagioAtivo ? $this->dadosCalendario($estagioAtivo) : null,
        ]);
    }

    public function store(Request $request)
    {
        $orientador = $this->estagioService->orientadorAtual($request);
        $dados = $request->validate([
            'aluno_id' => ['required', 'integer', 'exists:alunos,user_id'],
            'local' => ['required', 'string', 'max:150'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after:data_inicio'],
            'supervisor_id' => ['nullable', 'integer', 'exists:supervisores,supervisor_ID'],
        ], [
            'aluno_id.required' => 'Selecione o aluno para este estágio.',
            'aluno_id.exists' => 'O aluno selecionado não existe.',
            'local.required' => 'Informe o local do estágio.',
            'local.max' => 'O local deve ter no máximo 150 caracteres.',
            'data_inicio.required' => 'Informe a data inicial.',
            'data_inicio.date' => 'A data inicial é inválida.',
            'data_fim.required' => 'Informe a data final.',
            'data_fim.date' => 'A data final é inválida.',
            'data_fim.after' => 'A data final deve ser posterior à data inicial.',
            'supervisor_id.exists' => 'O supervisor selecionado não existe.',
        ]);

        $estagio = DB::transaction(function () use ($dados, $orientador) {
            $aluno = Aluno::where('user_id', $dados['aluno_id'])->lockForUpdate()->firstOrFail();

            Estagio::where('aluno_id', $aluno->user_id)
                ->where('status', Estagio::STATUS_ATIVO)
                ->whereDate('data_fim', '<', today()->toDateString())
                ->update(['status' => Estagio::STATUS_FINALIZADO]);

            $jaPossuiEstagioAtivo = Estagio::where('aluno_id', $aluno->user_id)
                ->where('status', Estagio::STATUS_ATIVO)
                ->exists();

            if ($jaPossuiEstagioAtivo) {
                throw ValidationException::withMessages([
                    'aluno_id' => 'Este aluno já possui um estágio ativo.',
                ]);
            }

            return Estagio::create([
                'aluno_id' => $aluno->user_id,
                'orientador_id' => $orientador->orientador_ID,
                'supervisor_id' => $dados['supervisor_id'] ?? null,
                'local' => $dados['local'],
                'data_inicio' => $dados['data_inicio'],
                'data_fim' => $dados['data_fim'],
                'status' => Estagio::STATUS_ATIVO,
            ]);
        });

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Estágio inicializado com sucesso.');
    }

    public function show(Request $request, int $estagioId)
    {
        $estagio = $this->estagioService->estagioAcessivel($request, $estagioId);
        if ($this->estagioService->statusApresentacao($estagio) === Estagio::STATUS_FINALIZADO && $estagio->status === Estagio::STATUS_ATIVO) {
            $estagio->update(['status' => Estagio::STATUS_FINALIZADO]);
        }
        $papel = $this->estagioService->usuarioAtual($request)->tipo;
        $supervisoresDisponiveis = $papel === 'orientador'
            ? Supervisor::with('usuario')->orderBy('empresa')->get()
            : collect();
        $estagio->load([
            'aluno',
            'jornada',
            'presencas' => function ($query) use ($papel) {
                if ($papel !== 'aluno') {
                    $query->where('modo', 'oficial');
                }
                $query->orderByDesc('data');
            },
            'orientador.usuario',
            'supervisor.usuario',
        ]);

        $criteriosFicha = [
            '01' => 'Assiduidade',
            '02' => 'Pontualidade',
            '03' => 'Disciplina',
            '04' => 'Urbanidade',
            '05' => 'Zelo Pessoal',
            '06' => 'Dedicação',
            '07' => 'Iniciativa',
            '08' => 'Criatividade',
            '09' => 'Capacidade de Planejar',
            '10' => 'Senso Analítico',
            '11' => 'Capacidade de Produção',
            '12' => 'Cumprimento das Metas',
            '13' => 'Desembaraço',
            '14' => 'Conhecimentos Gerais',
            '15' => 'Conhecimentos Específicos',
            '16' => 'Responsabilidade',
            '17' => 'Aceitação pelo Grupo',
            '18' => 'Capacidade de Liderança',
        ];

        return view('estagios.show', [
            'estagio' => $estagio,
            'papel' => $papel,
            'supervisoresDisponiveis' => $supervisoresDisponiveis,
            'metricas' => $this->estagioService->metricas($estagio),
            'estagioService' => $this->estagioService,
            'calendarData' => $this->dadosCalendario($estagio),
            'criteriosFicha' => $criteriosFicha,
        ]);
    }

    private function dadosCalendario(Estagio $estagio): array
    {
        $estagio->loadMissing(['jornada', 'presencas']);

        return [
            'inicio' => $estagio->data_inicio->toDateString(),
            'fim' => $estagio->data_fim->toDateString(),
            'hoje' => today()->toDateString(),
            'dias' => $estagio->jornada
                ? collect(['segunda' => 1, 'terca' => 2, 'quarta' => 3, 'quinta' => 4, 'sexta' => 5, 'sabado' => 6, 'domingo' => 7])
                    ->filter(fn (int $dia, string $campo) => $estagio->jornada->{$campo})
                    ->values()
                    ->all()
                : [],
            'presencas' => $estagio->presencas
                ->groupBy(fn (Presenca $presenca) => $presenca->data->toDateString())
                ->map(function ($presencasDoDia) {
                    $oficial = $presencasDoDia->firstWhere('modo', Presenca::MODO_OFICIAL);
                    $presenca = $oficial ?? $presencasDoDia->first();

                    return [
                        'modo' => $presenca->modo,
                        'status' => $presenca->status,
                        'tipo' => $presenca->tipo ?? Presenca::TIPO_COMPARECIMENTO,
                        'codigo' => $presenca->codigo,
                    ];
                }),
        ];
    }

    public function atribuirSupervisor(Request $request, int $estagioId)
    {
        $orientador = $this->estagioService->orientadorAtual($request);
        $estagio = $orientador->estagios()->findOrFail($estagioId);
        $dados = $request->validate([
            'supervisor_id' => ['required', 'integer', 'exists:supervisores,supervisor_ID'],
        ], [
            'supervisor_id.required' => 'Selecione o supervisor responsável.',
            'supervisor_id.exists' => 'O supervisor selecionado não existe.',
        ]);

        if (
            $estagio->supervisor_id !== null &&
            (int) $estagio->supervisor_id !== (int) $dados['supervisor_id'] &&
            $estagio->presencas()->where('modo', 'oficial')->exists()
        ) {
            throw ValidationException::withMessages([
                'supervisor_id' => 'O supervisor não pode ser trocado depois do envio de uma presença oficial.',
            ]);
        }

        $estagio->update(['supervisor_id' => $dados['supervisor_id']]);

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Supervisor responsável vinculado ao estágio.');
    }

    public function finalizar(Request $request, int $estagioId)
    {
        $orientador = $this->estagioService->orientadorAtual($request);
        $estagio = $orientador->estagios()->findOrFail($estagioId);

        if ($this->estagioService->statusApresentacao($estagio) !== Estagio::STATUS_ATIVO) {
            throw ValidationException::withMessages([
                'status' => 'Somente um estágio ativo pode ser finalizado.',
            ]);
        }

        $estagio->update(['status' => Estagio::STATUS_FINALIZADO]);

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Estágio finalizado. O histórico foi preservado.');
    }

    public function downloadFicha(Request $request, int $estagioId, FichaFrequenciaService $fichaService)
    {
        $supervisor = $this->estagioService->supervisorAtual($request);
        $estagio = $supervisor->estagios()->whereKey($estagioId)->firstOrFail();
        $ano = $request->query('ano') ? (int) $request->query('ano') : null;

        return $fichaService->downloadResponse($estagio, $ano);
    }

    public function downloadMinhaFicha(Request $request, FichaFrequenciaService $fichaService)
    {
        return response()->download($fichaService->getTemplatePath());
    }

    public function uploadFichaAssinada(Request $request, int $estagioId)
    {
        $supervisor = $this->estagioService->supervisorAtual($request);
        $estagio = $supervisor->estagios()->whereKey($estagioId)->firstOrFail();

        $request->validate([
            'ficha_assinada' => ['required', 'file', 'mimes:pdf,xlsx,png,jpg', 'max:10240'],
        ], [
            'ficha_assinada.required' => 'Selecione o arquivo da ficha de frequência assinada.',
            'ficha_assinada.mimes' => 'O arquivo da ficha deve ser em formato PDF, XLSX, PNG ou JPG.',
            'ficha_assinada.max' => 'O tamanho máximo do arquivo é de 10MB.',
        ]);

        $arquivo = $request->file('ficha_assinada');
        $caminho = $arquivo->store('fichas_assinadas', 'local');

        // Remove arquivo antigo se existir
        if ($estagio->ficha_assinada_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($estagio->ficha_assinada_path)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($estagio->ficha_assinada_path);
        }

        $estagio->update([
            'ficha_assinada_path' => $caminho,
            'ficha_assinada_em' => now(),
        ]);

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Ficha de frequência assinada enviada com sucesso para o orientador!');
    }

    public function uploadRelatorio(Request $request, int $estagioId)
    {
        $aluno = $this->estagioService->alunoAtual($request);
        $estagio = $aluno->estagios()->whereKey($estagioId)->firstOrFail();

        $request->validate([
            'relatorio_estagio' => ['required', 'file', 'mimes:pdf,docx,doc', 'max:20480'],
        ], [
            'relatorio_estagio.required' => 'Selecione o arquivo do relatório de estágio.',
            'relatorio_estagio.mimes' => 'O relatório deve ser em formato PDF ou DOCX/DOC.',
            'relatorio_estagio.max' => 'O tamanho máximo do relatório é de 20MB.',
        ]);

        $arquivo = $request->file('relatorio_estagio');
        $caminho = $arquivo->store('relatorios_estagio', 'local');

        // Remove arquivo antigo se existir
        if ($estagio->relatorio_estagio_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($estagio->relatorio_estagio_path)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($estagio->relatorio_estagio_path);
        }

        $estagio->update([
            'relatorio_estagio_path' => $caminho,
            'relatorio_estagio_em' => now(),
        ]);

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Relatório de estágio enviado com sucesso para o orientador!');
    }

    public function downloadFichaAssinada(Request $request, int $estagioId)
    {
        $orientador = $this->estagioService->orientadorAtual($request);
        $estagio = $orientador->estagios()->whereKey($estagioId)->firstOrFail();

        if (! $estagio->ficha_assinada_path || ! \Illuminate\Support\Facades\Storage::disk('local')->exists($estagio->ficha_assinada_path)) {
            abort(404, 'Ficha de frequência assinada não encontrada.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->download($estagio->ficha_assinada_path);
    }

    public function downloadRelatorio(Request $request, int $estagioId)
    {
        $orientador = $this->estagioService->orientadorAtual($request);
        $estagio = $orientador->estagios()->whereKey($estagioId)->firstOrFail();

        if (! $estagio->relatorio_estagio_path || ! \Illuminate\Support\Facades\Storage::disk('local')->exists($estagio->relatorio_estagio_path)) {
            abort(404, 'Relatório de estágio não encontrado.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->download($estagio->relatorio_estagio_path);
    }

    public function salvarAvaliacaoSupervisor(Request $request, int $estagioId)
    {
        $supervisor = $this->estagioService->supervisorAtual($request);
        $estagio = $supervisor->estagios()->whereKey($estagioId)->firstOrFail();

        $dados = $request->validate([
            'criterios' => ['required', 'array'],
            'criterios.*' => ['nullable', 'string', 'in:A,B,R,D,E'],
        ], [
            'criterios.required' => 'Envie os critérios de avaliação.',
            'criterios.*.in' => 'Os conceitos válidos são A (Excelente), B (Bom), R (Regular), D (Aceitável) ou E (Insuficiente).',
        ]);

        $estagio->update([
            'avaliacao_supervisor' => $dados['criterios'],
            'avaliacao_supervisor_em' => now(),
        ]);

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Avaliação conceitual do estagiário salva com sucesso!');
    }

    public function salvarAvaliacaoOrientador(Request $request, int $estagioId)
    {
        $orientador = $this->estagioService->orientadorAtual($request);
        $estagio = $orientador->estagios()->whereKey($estagioId)->firstOrFail();

        $dados = $request->validate([
            'nota' => ['required', 'string', 'in:A,B,C,D,E'],
            'parecer' => ['nullable', 'string', 'max:1000'],
        ], [
            'nota.required' => 'Selecione o conceito final do relatório do aluno.',
            'nota.in' => 'O conceito deve ser A, B, C, D ou E.',
            'parecer.max' => 'O parecer deve ter no máximo 1000 caracteres.',
        ]);

        $estagio->update([
            'avaliacao_orientador_nota' => $dados['nota'],
            'avaliacao_orientador_parecer' => $dados['parecer'] ?? null,
            'avaliacao_orientador_em' => now(),
        ]);

        return redirect()->route('estagios.show', $estagio)
            ->with('success', 'Avaliação do relatório e parecer do orientador salvos com sucesso!');
    }
}
