<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Estagio;
use App\Models\JornadaEstagio;
use App\Models\Orientador;
use App\Models\Presenca;
use App\Models\Supervisor;
use App\Models\Usuario;
use App\Services\FichaFrequenciaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SimuladorController extends Controller
{
    public function __construct(
        private readonly FichaFrequenciaService $fichaService,
    ) {}

    /**
     * Retorna o estado da simulação armazenado isoladamente na sessão do admin.
     */
    private function getDadosSimulacao(Request $request): array
    {
        $dadosPadrao = [
            'aluno' => [
                'nome' => 'João da Silva (Aluno Fictício)',
                'matricula' => '20261100TESTE',
                'curso' => 'Engenharia da Computação',
            ],
            'supervisor' => [
                'nome' => 'Carlos Eduardo Lima (Supervisor Fictício)',
                'cargo' => 'Gerente de Engenharia',
                'empresa' => 'TechCorp Inovações Fictícia S/A',
            ],
            'orientador' => [
                'nome' => 'Prof. Dr. Roberto Mendes (Orientador Fictício)',
                'siape' => '9876543',
            ],
            'estagio' => [
                'local' => 'TechCorp Inovações Fictícia S/A - Lab de P&D',
                'data_inicio' => Carbon::now()->startOfYear()->toDateString(),
                'data_fim' => Carbon::now()->endOfYear()->toDateString(),
                'status' => 'ativo',
                'horas_diarias' => 6.0,
                'segunda' => true,
                'terca' => true,
                'quarta' => true,
                'quinta' => true,
                'sexta' => true,
                'sabado' => false,
                'domingo' => false,
                'ficha_assinada_enviada' => false,
                'ficha_assinada_em' => null,
                'relatorio_enviado' => false,
                'relatorio_em' => null,
                'avaliacao_orientador_nota' => 'A',
                'avaliacao_orientador_parecer' => 'O aluno fictício demonstrou excelente aproveitamento técnico e cumpriu com exatidão a carga horária e objetivos do estágio.',
                'avaliacao_orientador_em' => null,
                'avaliacao_supervisor' => [
                    '01' => 'A', '02' => 'A', '03' => 'A', '04' => 'A', '05' => 'A', '06' => 'A',
                    '07' => 'A', '08' => 'A', '09' => 'A', '10' => 'A', '11' => 'A', '12' => 'A',
                    '13' => 'A', '14' => 'A', '15' => 'A', '16' => 'A', '17' => 'A', '18' => 'A',
                ],
                'avaliacao_supervisor_em' => null,
            ],
            'presencas' => [],
        ];

        return $request->session()->get('simulador_sandbox', $dadosPadrao);
    }

    private function salvarDadosSimulacao(Request $request, array $dados): void
    {
        $request->session()->put('simulador_sandbox', $dados);
    }

    public function index(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);
        $metricas = $this->calcularMetricas($simulacao);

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

        // Ordena presenças da mais recente para a mais antiga
        usort($simulacao['presencas'], function ($a, $b) {
            return strcmp($b['data'], $a['data']);
        });

        return view('admin.simulador.index', [
            'simulacao' => $simulacao,
            'metricas' => $metricas,
            'criteriosFicha' => $criteriosFicha,
        ]);
    }

    /**
     * Salva ou altera a jornada fictícia.
     */
    public function salvarJornada(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);

        $dados = $request->validate([
            'horas_diarias' => ['required', 'numeric', 'min:0.5', 'max:24'],
        ]);

        $simulacao['estagio']['horas_diarias'] = (float) $dados['horas_diarias'];
        $simulacao['estagio']['segunda'] = $request->boolean('segunda');
        $simulacao['estagio']['terca'] = $request->boolean('terca');
        $simulacao['estagio']['quarta'] = $request->boolean('quarta');
        $simulacao['estagio']['quinta'] = $request->boolean('quinta');
        $simulacao['estagio']['sexta'] = $request->boolean('sexta');
        $simulacao['estagio']['sabado'] = $request->boolean('sabado');
        $simulacao['estagio']['domingo'] = $request->boolean('domingo');

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', 'Jornada fictícia atualizada com sucesso!');
    }

    /**
     * Lançamento de frequência fictícia pontual sem restrições.
     */
    public function lancarFrequencia(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);

        $dados = $request->validate([
            'data' => ['required', 'date'],
            'tipo' => ['required', 'in:comparecimento,falta,licenca,feriado'],
            'modo' => ['required', 'in:oficial,pessoal'],
            'status' => ['required', 'in:pendente,aprovada,recusada'],
            'horas' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'observacao' => ['nullable', 'string', 'max:500'],
        ]);

        $data = $dados['data'];
        $horas = $dados['tipo'] === 'comparecimento'
            ? ($dados['horas'] ?? $simulacao['estagio']['horas_diarias'])
            : 0;

        // Remove registro prévio com mesma data e modo se existir
        $simulacao['presencas'] = array_values(array_filter($simulacao['presencas'], function ($p) use ($data, $dados) {
            return ! ($p['data'] === $data && $p['modo'] === $dados['modo']);
        }));

        $id = uniqid('sim_');
        $simulacao['presencas'][] = [
            'id' => $id,
            'data' => $data,
            'tipo' => $dados['tipo'],
            'modo' => $dados['modo'],
            'status' => $dados['modo'] === 'pessoal' ? 'pessoal' : $dados['status'],
            'horas' => (float) $horas,
            'observacao' => $dados['observacao'] ?? null,
            'parecer_supervisor' => null,
        ];

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', "Frequência simulada lançada para {$data}!");
    }

    /**
     * Geração rápida de lote de frequências fictícias.
     */
    public function gerarLoteFrequencia(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);

        $dados = $request->validate([
            'data_inicio_lote' => ['required', 'date'],
            'data_fim_lote' => ['required', 'date', 'after_or_equal:data_inicio_lote'],
            'tipo' => ['required', 'in:comparecimento,falta,licenca,feriado'],
            'status' => ['required', 'in:pendente,aprovada,recusada'],
            'incluir_fim_semana' => ['nullable', 'boolean'],
        ]);

        $inicio = Carbon::parse($dados['data_inicio_lote']);
        $fim = Carbon::parse($dados['data_fim_lote']);
        $horas = $dados['tipo'] === 'comparecimento' ? $simulacao['estagio']['horas_diarias'] : 0;

        $criados = 0;
        $cursor = $inicio->copy();

        while ($cursor->lte($fim)) {
            $isWeekend = $cursor->isWeekend();

            if (! $isWeekend || $request->boolean('incluir_fim_semana')) {
                $data = $cursor->toDateString();

                // Remove se já existia na data
                $simulacao['presencas'] = array_values(array_filter($simulacao['presencas'], function ($p) use ($data) {
                    return ! ($p['data'] === $data && $p['modo'] === 'oficial');
                }));

                $simulacao['presencas'][] = [
                    'id' => uniqid('sim_'),
                    'data' => $data,
                    'tipo' => $dados['tipo'],
                    'modo' => 'oficial',
                    'status' => $dados['status'],
                    'horas' => (float) $horas,
                    'observacao' => 'Gerado em Lote (Simulador)',
                    'parecer_supervisor' => null,
                ];
                $criados++;
            }

            $cursor->addDay();
        }

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', "Lote concluído: {$criados} dia(s) fictício(s) processados!");
    }

    /**
     * Decisão de presença (aprovar / recusar).
     */
    public function decidirPresenca(Request $request, string $presencaId)
    {
        $simulacao = $this->getDadosSimulacao($request);
        $acao = $request->input('acao');
        $status = $acao === 'aprovar' ? 'aprovada' : ($acao === 'recusar' ? 'recusada' : 'pendente');

        foreach ($simulacao['presencas'] as &$p) {
            if ($p['id'] === $presencaId) {
                $p['status'] = $status;
                $p['parecer_supervisor'] = $status === 'recusada' ? ($request->input('parecer_supervisor') ?: 'Recusado pelo Supervisor Fictício') : null;
                break;
            }
        }

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', "Frequência atualizada para '{$status}'!");
    }

    /**
     * Excluir presença da simulação.
     */
    public function excluirPresenca(Request $request, string $presencaId)
    {
        $simulacao = $this->getDadosSimulacao($request);

        $simulacao['presencas'] = array_values(array_filter($simulacao['presencas'], function ($p) use ($presencaId) {
            return $p['id'] !== $presencaId;
        }));

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', 'Registro removido da simulação!');
    }

    /**
     * Salvar 18 critérios do supervisor fictício.
     */
    public function salvarAvaliacaoSupervisor(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);
        $criterios = $request->input('criterios', []);

        $simulacao['estagio']['avaliacao_supervisor'] = $criterios;
        $simulacao['estagio']['avaliacao_supervisor_em'] = Carbon::now()->format('d/m/Y H:i');

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', 'Avaliação do Supervisor fictício salva com sucesso!');
    }

    /**
     * Salvar avaliação e parecer do orientador fictício.
     */
    public function salvarAvaliacaoOrientador(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);
        $dados = $request->validate([
            'nota' => ['required', 'string', 'in:A,B,C,D,E'],
            'parecer' => ['nullable', 'string', 'max:1000'],
        ]);

        $simulacao['estagio']['avaliacao_orientador_nota'] = $dados['nota'];
        $simulacao['estagio']['avaliacao_orientador_parecer'] = $dados['parecer'] ?? '';
        $simulacao['estagio']['avaliacao_orientador_em'] = Carbon::now()->format('d/m/Y H:i');

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', 'Avaliação e parecer do orientador fictício salvos com sucesso!');
    }

    /**
     * Simulação de envio de arquivos (ficha assinada / relatório).
     */
    public function uploadSimulado(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);
        $tipoDoc = $request->input('tipo_doc');

        if ($tipoDoc === 'ficha_assinada') {
            $simulacao['estagio']['ficha_assinada_enviada'] = true;
            $simulacao['estagio']['ficha_assinada_em'] = Carbon::now()->format('d/m/Y H:i');
        } else {
            $simulacao['estagio']['relatorio_enviado'] = true;
            $simulacao['estagio']['relatorio_em'] = Carbon::now()->format('d/m/Y H:i');
        }

        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', 'Envio simulado com sucesso!');
    }

    /**
     * Limpa apenas as frequências da simulação.
     */
    public function limparFrequencias(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);
        $simulacao['presencas'] = [];
        $this->salvarDadosSimulacao($request, $simulacao);

        return redirect()->route('admin.simulador')
            ->with('success', 'Todas as presenças da simulação foram zeradas!');
    }

    /**
     * Reseta completamente a simulação para o estado padrão fictício.
     */
    public function resetarSimulacao(Request $request)
    {
        $request->session()->forget('simulador_sandbox');

        return redirect()->route('admin.simulador')
            ->with('success', 'Ambiente de simulação resetado para o padrão fictício!');
    }

    private function parseDataSimulada(?string $valor): ?Carbon
    {
        if (empty($valor)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('d/m/Y H:i', $valor);
        } catch (\Throwable) {
            try {
                return Carbon::parse($valor);
            } catch (\Throwable) {
                return null;
            }
        }
    }

    /**
     * Exportação da Ficha Individual de Frequência (.xlsx) com dados 100% fictícios.
     */
    public function exportarFicha(Request $request)
    {
        $simulacao = $this->getDadosSimulacao($request);

        // Constrói modelo em memória (não persistido) compatível com o FichaFrequenciaService
        $estagioFake = new Estagio([
            'id' => 99999,
            'local' => $simulacao['estagio']['local'],
            'data_inicio' => $simulacao['estagio']['data_inicio'],
            'data_fim' => $simulacao['estagio']['data_fim'],
            'status' => 'ativo',
            'avaliacao_supervisor' => $simulacao['estagio']['avaliacao_supervisor'],
            'avaliacao_supervisor_em' => $this->parseDataSimulada($simulacao['estagio']['avaliacao_supervisor_em'] ?? null),
            'avaliacao_orientador_nota' => $simulacao['estagio']['avaliacao_orientador_nota'],
            'avaliacao_orientador_parecer' => $simulacao['estagio']['avaliacao_orientador_parecer'],
            'avaliacao_orientador_em' => $this->parseDataSimulada($simulacao['estagio']['avaliacao_orientador_em'] ?? null),
            'relatorio_estagio_em' => $this->parseDataSimulada($simulacao['estagio']['relatorio_em'] ?? null),
        ]);

        $alunoFake = new Aluno([
            'nome' => $simulacao['aluno']['nome'],
            'matricula' => $simulacao['aluno']['matricula'],
            'curso' => $simulacao['aluno']['curso'],
        ]);
        $alunoFake->setRelation('usuario', new Usuario(['Nome' => $simulacao['aluno']['nome'], 'Email' => 'aluno.ficticio@exemplo.com']));
        $estagioFake->setRelation('aluno', $alunoFake);

        $orientadorFake = new Orientador([
            'siape' => $simulacao['orientador']['siape'],
        ]);
        $orientadorFake->setRelation('usuario', new Usuario(['Nome' => $simulacao['orientador']['nome'], 'Email' => 'orientador.ficticio@exemplo.com']));
        $estagioFake->setRelation('orientador', $orientadorFake);

        $supervisorFake = new Supervisor([
            'cargo' => $simulacao['supervisor']['cargo'],
            'empresa' => $simulacao['supervisor']['empresa'],
        ]);
        $supervisorFake->setRelation('usuario', new Usuario(['Nome' => $simulacao['supervisor']['nome'], 'Email' => 'supervisor.ficticio@exemplo.com']));
        $estagioFake->setRelation('supervisor', $supervisorFake);

        $jornadaFake = new JornadaEstagio([
            'horas_diarias' => $simulacao['estagio']['horas_diarias'],
            'segunda' => $simulacao['estagio']['segunda'],
            'terca' => $simulacao['estagio']['terca'],
            'quarta' => $simulacao['estagio']['quarta'],
            'quinta' => $simulacao['estagio']['quinta'],
            'sexta' => $simulacao['estagio']['sexta'],
            'sabado' => $simulacao['estagio']['sabado'],
            'domingo' => $simulacao['estagio']['domingo'],
        ]);
        $estagioFake->setRelation('jornada', $jornadaFake);

        $presencasColecao = collect();
        foreach ($simulacao['presencas'] as $p) {
            $presencaModel = new Presenca([
                'data' => $p['data'],
                'horas' => $p['horas'],
                'tipo' => $p['tipo'],
                'modo' => $p['modo'],
                'status' => $p['status'],
                'observacao' => $p['observacao'] ?? null,
            ]);
            $presencasColecao->push($presencaModel);
        }
        $estagioFake->setRelation('presencas', $presencasColecao);

        $spreadsheet = $this->fichaService->preencherFicha($estagioFake, null, true);
        $nomeArquivo = 'Ficha_Individual_Frequencia_SIMULADA_CEFET.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $nomeArquivo, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $nomeArquivo . '"',
        ]);
    }

    private function calcularMetricas(array $simulacao): array
    {
        $metaHoras = 240;
        $totalPresencasAprovadas = 0;
        $minutosAprovados = 0;
        $minutosPendentes = 0;
        $minutosPessoais = 0;

        foreach ($simulacao['presencas'] as $p) {
            $horas = (float) $p['horas'];
            $minutos = (int) round($horas * 60);

            if ($p['modo'] === 'oficial') {
                if ($p['status'] === 'aprovada') {
                    $minutosAprovados += $minutos;
                    if ($p['tipo'] === 'comparecimento') {
                        $totalPresencasAprovadas++;
                    }
                } elseif ($p['status'] === 'pendente') {
                    $minutosPendentes += $minutos;
                }
            } else {
                $minutosPessoais += $minutos;
            }
        }

        $minutosTotaisProgresso = $minutosAprovados + $minutosPessoais;
        $metaMinutos = $metaHoras * 60;
        $percentual = $metaMinutos > 0 ? min(100, (int) round(($minutosTotaisProgresso / $metaMinutos) * 100)) : 0;

        return [
            'meta_horas' => $metaHoras,
            'total_presencas_aprovadas' => $totalPresencasAprovadas,
            'aprovadas_formatadas' => intdiv($minutosAprovados, 60) . 'h' . sprintf('%02d', $minutosAprovados % 60),
            'pendentes_formatadas' => intdiv($minutosPendentes, 60) . 'h' . sprintf('%02d', $minutosPendentes % 60),
            'pessoais_formatadas' => intdiv($minutosPessoais, 60) . 'h' . sprintf('%02d', $minutosPessoais % 60),
            'horas_progresso_formatadas' => intdiv($minutosTotaisProgresso, 60) . 'h' . sprintf('%02d', $minutosTotaisProgresso % 60),
            'percentual' => $percentual,
        ];
    }
}
