@extends('layouts.app')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="/dashboard" class="text-xs font-semibold text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Dashboard
                </a>
                <span class="text-slate-300 dark:text-slate-700">/</span>
                <span class="text-xs font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wider">Ambiente Sandbox</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-600 via-indigo-600 to-blue-600 flex items-center justify-center text-white shadow-md shadow-purple-500/20">
                    <span class="material-symbols-outlined text-[24px]">science</span>
                </span>
                Simulador de Lógica (Ambiente 100% Fictício)
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Teste e simule a lógica completa de <strong>Aluno</strong>, <strong>Orientador</strong> e <strong>Supervisor</strong> simultaneamente com dados puramente fictícios e isolados, sem tocar nos registros reais de estágios.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="POST" action="{{ route('admin.simulador.resetar') }}" onsubmit="return confirm('Deseja resetar o ambiente simulado para os valores padrões fictícios?');">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 px-3.5 py-2.5 text-xs font-semibold shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                    Resetar Simulação
                </button>
            </form>

            <a href="{{ route('admin.simulador.exportar.ficha') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 text-xs font-bold shadow-sm transition-all" title="Gerar e baixar a Ficha Oficial do CEFET preenchida com os dados simulados">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Exportar Ficha Simulação (.xlsx)
            </a>
        </div>
    </div>

    {{-- Alertas e Notificações --}}
    @if(session('success'))
        <div role="status" class="rounded-2xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/40 p-4 text-sm font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-2xl border border-rose-200 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-800 dark:text-rose-300">
            <ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Banner de Identificações Fictícias Isoladas --}}
    <div class="rounded-2xl border border-purple-200/80 dark:border-purple-800/80 bg-purple-50/40 dark:bg-purple-950/20 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3 border-b border-purple-100 dark:border-purple-900/40 pb-2">
            <span class="text-xs font-black uppercase tracking-wider text-purple-700 dark:text-purple-300 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">terminal</span>
                Entidades Fictícias do Cenário de Teste (Sandbox Isolado)
            </span>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-purple-200/70 dark:bg-purple-900/50 text-purple-900 dark:text-purple-200">
                Sem Vínculo com BD Real
            </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800">
                <span class="text-blue-600 dark:text-blue-400 font-bold block mb-0.5">ALUNO FICTÍCIO</span>
                <strong class="text-slate-900 dark:text-slate-100 text-sm block">{{ $simulacao['aluno']['nome'] }}</strong>
                <span class="text-slate-500 font-mono text-[11px] block">Matrícula: {{ $simulacao['aluno']['matricula'] }}</span>
                <span class="text-slate-400 text-[11px] block">{{ $simulacao['aluno']['curso'] }}</span>
            </div>
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800">
                <span class="text-purple-600 dark:text-purple-400 font-bold block mb-0.5">SUPERVISOR FICTÍCIO</span>
                <strong class="text-slate-900 dark:text-slate-100 text-sm block">{{ $simulacao['supervisor']['nome'] }}</strong>
                <span class="text-slate-500 text-[11px] block">{{ $simulacao['supervisor']['cargo'] }}</span>
                <span class="text-slate-400 text-[11px] block">{{ $simulacao['supervisor']['empresa'] }}</span>
            </div>
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800">
                <span class="text-indigo-600 dark:text-indigo-400 font-bold block mb-0.5">ORIENTADOR FICTÍCIO</span>
                <strong class="text-slate-900 dark:text-slate-100 text-sm block">{{ $simulacao['orientador']['nome'] }}</strong>
                <span class="text-slate-500 font-mono text-[11px] block">SIAPE: {{ $simulacao['orientador']['siape'] }}</span>
                <span class="text-slate-400 text-[11px] block">CEFET/RJ - Campus Maracanã</span>
            </div>
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800 flex flex-col justify-between">
                <div>
                    <span class="text-emerald-600 dark:text-emerald-400 font-bold block mb-0.5">VIGÊNCIA & JORNADA</span>
                    <strong class="text-slate-900 dark:text-slate-100 text-xs block">
                        {{ \Carbon\Carbon::parse($simulacao['estagio']['data_inicio'])->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($simulacao['estagio']['data_fim'])->format('d/m/Y') }}
                    </strong>
                    <span class="text-slate-500 text-[11px] block">{{ $simulacao['estagio']['horas_diarias'] }}h diárias</span>
                </div>
                <span class="text-emerald-600 dark:text-emerald-400 text-[10px] font-semibold">Sem travas de vigência</span>
            </div>
        </div>
    </div>

    {{-- Métricas em Tempo Real da Ficha Simulada --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Meta Carga</span>
            <p class="text-2xl font-black text-slate-900 dark:text-slate-100 mt-1">{{ $metricas['meta_horas'] }}h</p>
            <span class="text-[10px] text-slate-400">Exigência CEFET</span>
        </div>
        <div class="p-4 rounded-xl bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-200/60 dark:border-emerald-900/40">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Presenças (C)</span>
            <p class="text-2xl font-black text-emerald-700 dark:text-emerald-300 mt-1">{{ $metricas['aprovadas_formatadas'] }}</p>
            <span class="text-[10px] text-emerald-600/80">{{ $metricas['total_presencas_aprovadas'] }} dia(s) validados</span>
        </div>
        <div class="p-4 rounded-xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900/40">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Pendentes</span>
            <p class="text-2xl font-black text-amber-700 dark:text-amber-300 mt-1">{{ $metricas['pendentes_formatadas'] }}</p>
            <span class="text-[10px] text-amber-600/80">Aguardando supervisor</span>
        </div>
        <div class="p-4 rounded-xl bg-blue-50/60 dark:bg-blue-950/30 border border-blue-200/60 dark:border-blue-900/40">
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Progresso</span>
            <p class="text-2xl font-black text-blue-700 dark:text-blue-300 mt-1">{{ $metricas['percentual'] }}%</p>
            <span class="text-[10px] text-blue-600/80">{{ $metricas['horas_progresso_formatadas'] }} acumuladas</span>
        </div>
        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Exportar Ficha</span>
                <a href="{{ route('admin.simulador.exportar.ficha') }}" class="mt-1 inline-flex items-center gap-1 text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline">
                    <span class="material-symbols-outlined text-[16px]">file_download</span> Baixar Excel
                </a>
            </div>
            <form method="POST" action="{{ route('admin.simulador.limpar.frequencias') }}" onsubmit="return confirm('Deseja zerar os registros de presença simulados?');">
                @csrf
                <button class="text-[10px] text-rose-500 hover:text-rose-700 underline font-semibold mt-1">Limpar presenças</button>
            </form>
        </div>
    </div>

    {{-- PAINEL TRIPLO MULTI-PAPEL --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- 1. PAPEL ALUNO FICTÍCIO --}}
        <div class="rounded-2xl border border-blue-200 dark:border-blue-900/60 bg-white dark:bg-slate-900 shadow-sm overflow-hidden flex flex-col">
            <div class="p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px]">school</span>
                    <div>
                        <h2 class="text-sm font-bold">1. Visão do Aluno Fictício</h2>
                        <p class="text-[11px] text-blue-100">Bater ponto e registrar frequências</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-bold uppercase tracking-wider">Simulação</span>
            </div>

            <div class="p-5 space-y-5 flex-1 flex flex-col justify-between">
                {{-- Lançamento Pontual --}}
                <form method="POST" action="{{ route('admin.simulador.lancar.frequencia') }}" class="space-y-3">
                    @csrf
                    <div class="p-2.5 rounded-xl bg-blue-50/50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/30 text-xs text-blue-800 dark:text-blue-300">
                        Insira qualquer data (inclusive fins de semana ou fora do período letivo).
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Data da Frequência</label>
                        <input type="date" name="data" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-3 focus:ring-blue-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Situação / Código</label>
                            <select name="tipo" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-2 focus:ring-blue-500">
                                <option value="comparecimento">C - Comparecimento</option>
                                <option value="falta">F - Falta</option>
                                <option value="licenca">L - Licença</option>
                                <option value="feriado">X - Feriado / Sem Expediente</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Status Inicial</label>
                            <select name="status" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-2 focus:ring-blue-500">
                                <option value="aprovada">Já Aprovada (C)</option>
                                <option value="pendente">Pendente de Validação</option>
                                <option value="recusada">Recusada</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Modo</label>
                            <select name="modo" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-2 focus:ring-blue-500">
                                <option value="oficial">Oficial (conta na ficha)</option>
                                <option value="pessoal">Pessoal (controle)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Horas Diárias</label>
                            <input type="number" step="0.5" name="horas" value="{{ $simulacao['estagio']['horas_diarias'] }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-3">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Observação / Motivo</label>
                        <input type="text" name="observacao" placeholder="Opcional ou motivo..." class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-3">
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition-all flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">add_task</span>
                        Lançar Ponto do Aluno
                    </button>
                </form>

                {{-- Gerador em Lote Fictício --}}
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                    <span class="text-xs font-bold text-slate-900 dark:text-slate-100 flex items-center gap-1">
                        <span class="material-symbols-outlined text-blue-600 text-[16px]">bolt</span>
                        Preenchimento em Lote (ex: Mês Todo)
                    </span>

                    <form method="POST" action="{{ route('admin.simulador.gerar.lote') }}" class="space-y-2">
                        @csrf
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] text-slate-500 mb-0.5">De:</label>
                                <input type="date" name="data_inicio_lote" value="{{ \Carbon\Carbon::parse($simulacao['estagio']['data_inicio'])->format('Y-m-01') }}" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-[11px] py-1.5 px-2">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500 mb-0.5">Até:</label>
                                <input type="date" name="data_fim_lote" value="{{ \Carbon\Carbon::parse($simulacao['estagio']['data_inicio'])->copy()->endOfMonth()->format('Y-m-d') }}" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-[11px] py-1.5 px-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="tipo" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-[11px] py-1.5 px-2">
                                <option value="comparecimento">Comparecimento (C)</option>
                                <option value="falta">Falta (F)</option>
                            </select>
                            <select name="status" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-[11px] py-1.5 px-2">
                                <option value="aprovada">Aprovada</option>
                                <option value="pendente">Pendente</option>
                            </select>
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" name="incluir_fim_semana" value="1" class="rounded border-slate-300 text-blue-600">
                            Incluir Sábados e Domingos
                        </label>

                        <button type="submit" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition-all">
                            Popular Período Simulado
                        </button>
                    </form>
                </div>

                {{-- Envio do Relatório Fictício --}}
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2">
                    <span class="text-xs font-bold text-slate-900 dark:text-slate-100 flex items-center gap-1">
                        <span class="material-symbols-outlined text-indigo-600 text-[16px]">description</span>
                        Relatório de Estágio do Aluno
                    </span>
                    <p class="text-[11px] text-slate-500">
                        Status: <strong class="{{ $simulacao['estagio']['relatorio_enviado'] ? 'text-emerald-600' : 'text-amber-500' }}">{{ $simulacao['estagio']['relatorio_enviado'] ? 'Enviado (' . $simulacao['estagio']['relatorio_em'] . ')' : 'Pendente' }}</strong>
                    </p>

                    <form method="POST" action="{{ route('admin.simulador.upload') }}">
                        @csrf
                        <input type="hidden" name="tipo_doc" value="relatorio">
                        <button type="submit" class="w-full py-2 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-900/60 text-xs font-semibold hover:bg-indigo-100 transition-colors">
                            Simular Envio de Relatório
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 2. PAPEL SUPERVISOR FICTÍCIO --}}
        <div class="rounded-2xl border border-purple-200 dark:border-purple-900/60 bg-white dark:bg-slate-900 shadow-sm overflow-hidden flex flex-col">
            <div class="p-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px]">badge</span>
                    <div>
                        <h2 class="text-sm font-bold">2. Visão do Supervisor Fictício</h2>
                        <p class="text-[11px] text-purple-100">Validar pontos, jornada e critérios</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-bold uppercase tracking-wider">Simulação</span>
            </div>

            <div class="p-5 space-y-5 flex-1 flex flex-col justify-between">
                {{-- Configurar Jornada --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-900 dark:text-slate-100">Definir Jornada da Empresa</span>
                        <span class="text-[11px] font-semibold text-purple-600 dark:text-purple-400">
                            {{ $simulacao['estagio']['horas_diarias'] * count(array_filter([$simulacao['estagio']['segunda'], $simulacao['estagio']['terca'], $simulacao['estagio']['quarta'], $simulacao['estagio']['quinta'], $simulacao['estagio']['sexta'], $simulacao['estagio']['sabado'], $simulacao['estagio']['domingo']])) }}h / semana
                        </span>
                    </div>
                    <form method="POST" action="{{ route('admin.simulador.salvar.jornada') }}" class="space-y-2.5">
                        @csrf
                        <div class="flex items-center gap-3">
                            <label class="text-xs text-slate-600 dark:text-slate-400">Horas diárias:</label>
                            <input type="number" step="0.25" min="1" max="24" name="horas_diarias" value="{{ $simulacao['estagio']['horas_diarias'] }}" class="w-24 rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-xs py-1 px-2 text-center font-bold">
                            <button type="submit" class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-semibold">Salvar</button>
                        </div>
                        <div class="grid grid-cols-4 sm:grid-cols-7 gap-1 text-[11px]">
                            @foreach(['segunda'=>'Seg', 'terca'=>'Ter', 'quarta'=>'Qua', 'quinta'=>'Qui', 'sexta'=>'Sex', 'sabado'=>'Sáb', 'domingo'=>'Dom'] as $c => $nome)
                                <label class="flex flex-col items-center p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 has-[:checked]:bg-purple-50 dark:has-[:checked]:bg-purple-950/40 has-[:checked]:border-purple-400">
                                    <input type="checkbox" name="{{ $c }}" value="1" @checked($simulacao['estagio'][$c]) class="rounded border-slate-300 text-purple-600 sr-only">
                                    <span class="font-bold">{{ $nome }}</span>
                                </label>
                            @endforeach
                        </div>
                    </form>
                </div>

                {{-- 18 Critérios Oficiais Fictícios --}}
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-900 dark:text-slate-100">Avaliação Conceitual (18 Critérios)</span>
                        <span class="text-[11px] text-purple-600 dark:text-purple-400 font-semibold">Ficha Oficial</span>
                    </div>
                    <form method="POST" action="{{ route('admin.simulador.avaliacao.supervisor') }}" class="space-y-3">
                        @csrf
                        <div class="max-h-48 overflow-y-auto space-y-1.5 p-2 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700">
                            @foreach($criteriosFicha as $cod => $nome)
                                @php $val = $simulacao['estagio']['avaliacao_supervisor'][$cod] ?? 'A'; @endphp
                                <div class="flex items-center justify-between text-xs py-1 border-b border-slate-100 dark:border-slate-700/50 last:border-0">
                                    <span class="text-[11px] text-slate-700 dark:text-slate-300 truncate max-w-[170px]">{{ $cod }}. {{ $nome }}</span>
                                    <select name="criterios[{{ $cod }}]" class="text-[11px] font-bold py-0.5 px-1.5 rounded border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                                        @foreach(['A'=>'A (Exc)', 'B'=>'B (Bom)', 'R'=>'R (Reg)', 'D'=>'D (Aceit)', 'E'=>'E (Ins)'] as $k => $label)
                                            <option value="{{ $k }}" {{ $val === $k ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="w-full py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            Salvar 18 Critérios Simulados
                        </button>
                    </form>
                </div>

                {{-- Envio Simulado da Ficha Assinada --}}
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2">
                    <span class="text-xs font-bold text-slate-900 dark:text-slate-100 flex items-center gap-1">
                        <span class="material-symbols-outlined text-emerald-600 text-[16px]">verified</span>
                        Ficha Assinada (gov.br)
                    </span>
                    <p class="text-[11px] text-slate-500">
                        Status: <strong class="{{ $simulacao['estagio']['ficha_assinada_enviada'] ? 'text-emerald-600' : 'text-amber-500' }}">{{ $simulacao['estagio']['ficha_assinada_enviada'] ? 'Enviada (' . $simulacao['estagio']['ficha_assinada_em'] . ')' : 'Pendente' }}</strong>
                    </p>

                    <form method="POST" action="{{ route('admin.simulador.upload') }}">
                        @csrf
                        <input type="hidden" name="tipo_doc" value="ficha_assinada">
                        <button type="submit" class="w-full py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-900/60 text-xs font-semibold hover:bg-emerald-100 transition-colors">
                            Simular Envio de Ficha Assinada
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 3. PAPEL ORIENTADOR FICTÍCIO --}}
        <div class="rounded-2xl border border-indigo-200 dark:border-indigo-900/60 bg-white dark:bg-slate-900 shadow-sm overflow-hidden flex flex-col">
            <div class="p-4 bg-gradient-to-r from-indigo-600 to-blue-700 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px]">psychology</span>
                    <div>
                        <h2 class="text-sm font-bold">3. Visão do Orientador Fictício</h2>
                        <p class="text-[11px] text-indigo-100">Avaliar relatório e validar ficha</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-bold uppercase tracking-wider">Simulação</span>
            </div>

            <div class="p-5 space-y-5 flex-1 flex flex-col justify-between">
                {{-- Avaliação do Relatório e Parecer --}}
                <form method="POST" action="{{ route('admin.simulador.avaliacao.orientador') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Conceito Final do Relatório</label>
                        <select name="nota" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-3 font-bold focus:ring-indigo-500">
                            @foreach(['A'=>'Conceito A (Excelente)', 'B'=>'Conceito B (Bom)', 'C'=>'Conceito C (Satisfatório)', 'D'=>'Conceito D (Aceitável)', 'E'=>'Conceito E (Insuficiente)'] as $nota => $desc)
                                <option value="{{ $nota }}" {{ ($simulacao['estagio']['avaliacao_orientador_nota'] ?? 'A') === $nota ? 'selected' : '' }}>{{ $desc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Parecer do Orientador</label>
                        <textarea name="parecer" rows="3" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-2 px-3" placeholder="Insira o parecer oficial do professor orientador...">{{ $simulacao['estagio']['avaliacao_orientador_parecer'] }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        Salvar Conceito & Parecer Simulado
                    </button>
                </form>

                {{-- Status dos Documentos Recebidos --}}
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2.5 text-xs">
                    <span class="font-bold text-slate-900 dark:text-slate-100 block">Documentação do Estágio Simulado:</span>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-emerald-600">verified</span>
                            Ficha Assinada:
                        </span>
                        <span class="font-bold {{ $simulacao['estagio']['ficha_assinada_enviada'] ? 'text-emerald-600' : 'text-amber-500' }}">
                            {{ $simulacao['estagio']['ficha_assinada_enviada'] ? 'Recebida' : 'Pendente' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-blue-600">description</span>
                            Relatório de Atividades:
                        </span>
                        <span class="font-bold {{ $simulacao['estagio']['relatorio_enviado'] ? 'text-blue-600' : 'text-amber-500' }}">
                            {{ $simulacao['estagio']['relatorio_enviado'] ? 'Recebido' : 'Pendente' }}
                        </span>
                    </div>
                </div>

                {{-- Exportação da Planilha Oficial Fictícia --}}
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2">
                    <a href="{{ route('admin.simulador.exportar.ficha') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-500/20 transition-all">
                        <span class="material-symbols-outlined text-[20px]">table_chart</span>
                        Exportar Ficha Oficial CEFET (.xlsx)
                    </a>
                    <p class="text-[11px] text-slate-400 text-center">
                        Gera o modelo oficial preenchido com todas as presenças, fórmulas e notas fictícias.
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- TABELA DE HISTÓRICO DE FREQUÊNCIAS SIMULADAS --}}
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50 dark:bg-slate-800/60">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-purple-600 text-[22px]">calendar_view_week</span>
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">
                    Frequências Registradas na Simulação ({{ count($simulacao['presencas']) }} registros)
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.simulador.exportar.ficha') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">download</span> Exportar Planilha (.xlsx)
                </a>
            </div>
        </div>

        @if(empty($simulacao['presencas']))
            <div class="p-10 text-center text-slate-500 dark:text-slate-400 text-sm">
                Nenhum registro de frequência simulado até o momento. Utilize o painel <strong>1. Visão do Aluno</strong> acima para lançar pontos ou gerar um lote.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/80">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Data</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Dia da Semana</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Código / Tipo</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Horas</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Modo</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Observação / Parecer</th>
                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Ação do Supervisor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($simulacao['presencas'] as $p)
                            @php
                                $dataCarb = \Carbon\Carbon::parse($p['data']);
                                $diasPt = [1=>'Segunda', 2=>'Terça', 3=>'Quarta', 4=>'Quinta', 5=>'Sexta', 6=>'Sábado', 7=>'Domingo'];
                                $nomeDia = $diasPt[$dataCarb->dayOfWeekIso] ?? '';
                                $isFimDeSemana = $dataCarb->isWeekend();

                                $codigos = [
                                    'comparecimento' => 'C',
                                    'falta' => 'F',
                                    'licenca' => 'L',
                                    'feriado' => 'X',
                                ];
                                $codigo = $codigos[$p['tipo']] ?? 'C';

                                $badgeClasses = [
                                    'comparecimento' => 'bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 border border-emerald-300',
                                    'falta' => 'bg-rose-100 dark:bg-rose-950/70 text-rose-800 dark:text-rose-300 border border-rose-300',
                                    'licenca' => 'bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300 border border-amber-300',
                                    'feriado' => 'bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-300 border border-slate-300',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-5 py-3 font-semibold text-slate-900 dark:text-slate-100 font-mono text-xs">
                                    {{ $dataCarb->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-600 dark:text-slate-400">
                                    <span class="{{ $isFimDeSemana ? 'font-bold text-purple-600 dark:text-purple-400' : '' }}">
                                        {{ $nomeDia }}
                                        @if($isFimDeSemana) (FDS) @endif
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-bold {{ $badgeClasses[$p['tipo']] ?? '' }}">
                                        <span class="font-mono">{{ $codigo }}</span>
                                        <span>{{ ucfirst($p['tipo']) }}</span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 font-mono text-xs text-slate-700 dark:text-slate-300">
                                    {{ $p['horas'] > 0 ? $p['horas'] . 'h' : '—' }}
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-500 capitalize">
                                    {{ $p['modo'] }}
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold
                                        {{ $p['status'] === 'aprovada'
                                            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400'
                                            : ($p['status'] === 'recusada'
                                                ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400'
                                                : ($p['status'] === 'pessoal' ? 'bg-blue-50 dark:bg-blue-950/40 text-blue-700' : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400')) }}">
                                        {{ ucfirst($p['status']) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-600 dark:text-slate-300 max-w-xs truncate">
                                    {{ $p['observacao'] ?? '—' }}
                                    @if(!empty($p['parecer_supervisor']))
                                        <span class="text-rose-600 block text-[10px]">Parecer: {{ $p['parecer_supervisor'] }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if($p['status'] !== 'aprovada')
                                            <form method="POST" action="{{ route('admin.simulador.decidir.presenca', $p['id']) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="acao" value="aprovar">
                                                <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold transition-colors" title="Aprovar Presença Fictícia">
                                                    Aprovar
                                                </button>
                                            </form>
                                        @endif
                                        @if($p['status'] !== 'recusada')
                                            <form method="POST" action="{{ route('admin.simulador.decidir.presenca', $p['id']) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="acao" value="recusar">
                                                <button type="submit" class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-semibold transition-colors" title="Recusar Presença Fictícia">
                                                    Recusar
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.simulador.excluir.presenca', $p['id']) }}" class="inline" onsubmit="return confirm('Remover este registro simulado?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition-colors" title="Excluir">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

</main>
@endsection
