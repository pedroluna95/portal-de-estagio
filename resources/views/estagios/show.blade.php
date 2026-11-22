@extends('layouts.app')

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('estagios.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Voltar aos estágios
        </a>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
            {{ $estagio->status === 'ativo' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
            Estágio {{ ucfirst($estagio->status) }}
        </span>
    </div>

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

    {{-- Visão Geral do Estágio --}}
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-7 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Dados do Estágio</span>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100 mt-1">{{ $estagio->local }}</h1>
                <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                    <span>Aluno: <strong class="text-slate-700 dark:text-slate-200">{{ $estagio->aluno->nome }}</strong> ({{ $estagio->aluno->matricula }})</span>
                    <span>Orientador: <strong class="text-slate-700 dark:text-slate-200">{{ $estagio->orientador->usuario->Nome }}</strong></span>
                    <span>Supervisor: <strong class="text-slate-700 dark:text-slate-200">{{ $estagio->supervisor?->usuario?->Nome ?? 'Não vinculado' }}</strong></span>
                    <span>Período: <strong class="text-slate-700 dark:text-slate-200">{{ $estagio->data_inicio->format('d/m/Y') }} a {{ $estagio->data_fim->format('d/m/Y') }}</strong></span>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($papel === 'supervisor')
                    <a href="{{ route('estagios.ficha', $estagio) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-colors" title="Baixar Ficha de Frequência preenchida automaticamente em Excel">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Baixar Ficha (.xlsx)
                    </a>
                @endif
                @if($papel === 'orientador' && $estagio->status === 'ativo')
                    <form method="POST" action="{{ route('estagios.finalizar', $estagio) }}" onsubmit="return confirm('Deseja realmente finalizar este estágio? O histórico de presenças será mantido.');">
                        @csrf
                        <button class="px-4 py-2 rounded-xl text-xs font-semibold text-rose-600 border border-rose-200 dark:border-rose-900/60 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors">
                            Finalizar Estágio
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Cards de Metrificação --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-5">
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Carga Mínima</span>
                <p class="text-2xl font-black text-slate-900 dark:text-slate-100 mt-1">{{ $metricas['meta_horas'] }}h</p>
            </div>
            <div class="p-4 rounded-xl bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-200/60 dark:border-emerald-900/40">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Aprovadas</span>
                <p class="text-2xl font-black text-emerald-700 dark:text-emerald-300 mt-1">{{ $metricas['aprovadas_formatadas'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-blue-50/60 dark:bg-blue-950/30 border border-blue-200/60 dark:border-blue-900/40">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Pessoais</span>
                <p class="text-2xl font-black text-blue-700 dark:text-blue-300 mt-1">{{ $metricas['pessoais_contabilizadas_formatadas'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900/40">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Pendentes</span>
                <p class="text-2xl font-black text-amber-700 dark:text-amber-300 mt-1">{{ $metricas['pendentes_formatadas'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Restantes</span>
                <p class="text-2xl font-black text-slate-900 dark:text-slate-100 mt-1">{{ $metricas['restantes_formatadas'] }}</p>
            </div>
        </div>

        {{-- Barra de Progresso --}}
        <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
            <div class="flex justify-between items-center text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">
                <span>Progresso das horas mínimas · {{ $metricas['horas_progresso_formatadas'] }} de {{ $metricas['meta_horas'] }}h</span>
                <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $metricas['percentual'] }}%</span>
            </div>
            <div class="h-4 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $metricas['percentual'] }}">
                <div class="flex h-full overflow-hidden rounded-full" style="width: {{ $metricas['percentual'] }}%; min-width: {{ $metricas['percentual'] > 0 ? '12px' : '0' }}; max-width: 100%">
                    @if($metricas['horas_progresso_minutos'] > 0)
                        <div class="h-full shrink-0 bg-emerald-500" style="width: {{ $metricas['aprovadas_minutos'] / $metricas['horas_progresso_minutos'] * 100 }}%"></div>
                        <div class="h-full shrink-0 bg-blue-500" style="width: {{ $metricas['pessoais_contabilizadas_minutos'] / $metricas['horas_progresso_minutos'] * 100 }}%"></div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Seção de Documentos Finais do Estágio (Ficha Assinada e Relatório) --}}
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-7 shadow-sm">
        <div class="flex items-center gap-2 mb-2">
            <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-[22px]">assignment_turned_in</span>
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Documentação e Relatórios Finais</h2>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">
            Envio e recebimento da ficha de frequência assinada externamente (gov.br) e do relatório final de estágio do estudante.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Card 1: Ficha de Frequência Assinada (Supervisor envia, Orientador recebe) --}}
            <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 bg-slate-50/50 dark:bg-slate-800/30 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-emerald-600">verified</span>
                            Ficha de Frequência Assinada (gov.br)
                        </span>
                        @if($estagio->ficha_assinada_path)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60">
                                Enviada
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200/60">
                                Pendente
                            </span>
                        @endif
                    </div>

                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-4">
                        O supervisor baixa a ficha, assina digitalmente no portal do gov.br e anexa aqui para envio direto ao orientador.
                    </p>

                    @if($estagio->ficha_assinada_path)
                        <div class="mb-4 p-3 rounded-lg bg-emerald-50/60 dark:bg-emerald-950/20 border border-emerald-200/60 dark:border-emerald-900/40 text-xs text-emerald-800 dark:text-emerald-300 flex items-center justify-between">
                            <span>Enviada em {{ $estagio->ficha_assinada_em?->format('d/m/Y H:i') ?? '—' }}</span>
                            @if($papel === 'orientador')
                                <a href="{{ route('estagios.download.ficha', $estagio) }}" class="inline-flex items-center gap-1 font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                                    <span class="material-symbols-outlined text-[16px]">download</span>
                                    Baixar arquivo
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                @if($papel === 'supervisor')
                    <form method="POST" action="{{ route('estagios.upload.ficha', $estagio) }}" enctype="multipart/form-data" class="space-y-3 pt-3 border-t border-slate-200 dark:border-slate-700">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                {{ $estagio->ficha_assinada_path ? 'Substituir ficha assinada' : 'Fazer upload da ficha assinada' }} (PDF/XLSX/Imagem)
                            </label>
                            <input type="file" name="ficha_assinada" accept=".pdf,.xlsx,.png,.jpg,.jpeg" required
                                   class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200" />
                        </div>
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[16px]">upload_file</span>
                            Enviar Ficha Assinada ao Orientador
                        </button>
                    </form>
                @elseif($papel === 'orientador' && $estagio->ficha_assinada_path)
                    <div class="pt-2">
                        <a href="{{ route('estagios.download.ficha', $estagio) }}" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            Baixar Ficha de Frequência Assinada
                        </a>
                    </div>
                @endif
            </div>

            {{-- Card 2: Relatório de Estágio (Aluno envia, Orientador recebe) --}}
            <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 bg-slate-50/50 dark:bg-slate-800/30 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-blue-600">description</span>
                            Relatório de Estágio do Aluno
                        </span>
                        @if($estagio->relatorio_estagio_path)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60">
                                Enviado
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200/60">
                                Pendente
                            </span>
                        @endif
                    </div>

                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-4">
                        O aluno anexa seu relatório detalhado de atividades desenvolvidas para avaliação exclusiva do orientador.
                    </p>

                    @if($estagio->relatorio_estagio_path)
                        <div class="mb-4 p-3 rounded-lg bg-emerald-50/60 dark:bg-emerald-950/20 border border-emerald-200/60 dark:border-emerald-900/40 text-xs text-emerald-800 dark:text-emerald-300 flex items-center justify-between">
                            <span>Enviado em {{ $estagio->relatorio_estagio_em?->format('d/m/Y H:i') ?? '—' }}</span>
                            @if($papel === 'orientador')
                                <a href="{{ route('estagios.download.relatorio', $estagio) }}" class="inline-flex items-center gap-1 font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                                    <span class="material-symbols-outlined text-[16px]">download</span>
                                    Baixar arquivo
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                @if($papel === 'aluno')
                    <form method="POST" action="{{ route('estagios.upload.relatorio', $estagio) }}" enctype="multipart/form-data" class="space-y-3 pt-3 border-t border-slate-200 dark:border-slate-700">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                {{ $estagio->relatorio_estagio_path ? 'Substituir relatório' : 'Fazer upload do relatório de estágio' }} (PDF/DOCX)
                            </label>
                            <input type="file" name="relatorio_estagio" accept=".pdf,.doc,.docx" required
                                   class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200" />
                        </div>
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[16px]">upload_file</span>
                            Enviar Relatório ao Orientador
                        </button>
                    </form>
                @elseif($papel === 'orientador' && $estagio->relatorio_estagio_path)
                    <div class="pt-2">
                        <a href="{{ route('estagios.download.relatorio', $estagio) }}" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            Baixar Relatório de Estágio do Aluno
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Seção: Avaliações do Estágio (Ficha de Frequência e Relatório) --}}
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-7 shadow-sm space-y-6">
        <div class="border-b border-slate-100 dark:border-slate-800 pb-4">
            <div class="flex items-center gap-2 mb-1">
                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-[24px]">rate_review</span>
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Avaliações do Estágio e Dados da Ficha</h2>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Acompanhamento completo de presenças, carga horária e conceitos atribuídos pelo supervisor e professor orientador segundo a Ficha Individual de Frequência oficial.
            </p>
        </div>

        {{-- Resumo Geral da Ficha (Presenças, Carga Horária e Notas) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60 flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total de Presenças (C)</span>
                    <p class="text-2xl font-black text-slate-900 dark:text-slate-100 mt-1">{{ $metricas['total_presencas_aprovadas'] }} dias</p>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Dias oficiais validados</span>
                </div>
                <span class="material-symbols-outlined text-emerald-600 text-[28px]">event_available</span>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60 flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Carga Horária Total</span>
                    <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">{{ $metricas['aprovadas_formatadas'] }}</p>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">De {{ $metricas['meta_horas'] }}h previstas</span>
                </div>
                <span class="material-symbols-outlined text-blue-600 text-[28px]">schedule</span>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60 flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Avaliação do Supervisor</span>
                    <p class="text-2xl font-black text-slate-900 dark:text-slate-100 mt-1">
                        @if($estagio->avaliacao_supervisor_em)
                            {{ count(array_filter($estagio->avaliacao_supervisor ?? [])) }}/18 <span class="text-xs font-semibold text-slate-500">itens</span>
                        @else
                            <span class="text-sm font-semibold text-amber-600 dark:text-amber-400">Pendente</span>
                        @endif
                    </p>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">
                        {{ $estagio->avaliacao_supervisor_em ? 'Em ' . $estagio->avaliacao_supervisor_em->format('d/m/Y') : 'Aguardando supervisor' }}
                    </span>
                </div>
                <span class="material-symbols-outlined text-purple-600 text-[28px]">badge</span>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60 flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Conceito do Orientador</span>
                    <p class="text-2xl font-black text-slate-900 dark:text-slate-100 mt-1">
                        @if($estagio->avaliacao_orientador_nota)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-black text-lg">
                                {{ $estagio->avaliacao_orientador_nota }}
                            </span>
                        @else
                            <span class="text-sm font-semibold text-amber-600 dark:text-amber-400">Pendente</span>
                        @endif
                    </p>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">
                        {{ $estagio->avaliacao_orientador_em ? 'Em ' . $estagio->avaliacao_orientador_em->format('d/m/Y') : 'Aguardando orientador' }}
                    </span>
                </div>
                <span class="material-symbols-outlined text-indigo-600 text-[28px]">school</span>
            </div>
        </div>

        {{-- Painel 1: Formulário / Visualização da Avaliação Conceitual do Supervisor (18 Critérios) --}}
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 bg-slate-50/50 dark:bg-slate-800/30">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-200 dark:border-slate-700">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-purple-600 text-[20px]">person_check</span>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">
                            Avaliação Conceitual do Estagiário (Uso do Supervisor na Empresa)
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Critérios oficiais da Ficha de Frequência do CEFET/RJ: A (Excelente), B (Bom), R (Regular), D (Aceitável), E (Insuficiente).
                    </p>
                </div>
                @if($estagio->avaliacao_supervisor_em)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60">
                        Preenchido em {{ $estagio->avaliacao_supervisor_em->format('d/m/Y H:i') }}
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200/60">
                        Não preenchido
                    </span>
                @endif
            </div>

            @if($papel === 'supervisor')
                {{-- Formulário editável pelo Supervisor --}}
                <form method="POST" action="{{ route('estagios.avaliacao.supervisor', $estagio) }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($criteriosFicha as $codigo => $titulo)
                            @php
                                $valorAtual = $estagio->avaliacao_supervisor[$codigo] ?? '';
                            @endphp
                            <div class="flex items-center justify-between gap-3 p-3 rounded-lg bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800">
                                <span class="text-xs font-medium text-slate-800 dark:text-slate-200">
                                    <strong class="text-slate-500 dark:text-slate-400">{{ $codigo }}</strong> - {{ $titulo }}
                                </span>
                                <select name="criterios[{{ $codigo }}]" class="text-xs font-bold rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 py-1 px-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">—</option>
                                    <option value="A" {{ $valorAtual === 'A' ? 'selected' : '' }}>A (Excelente)</option>
                                    <option value="B" {{ $valorAtual === 'B' ? 'selected' : '' }}>B (Bom)</option>
                                    <option value="R" {{ $valorAtual === 'R' ? 'selected' : '' }}>R (Regular)</option>
                                    <option value="D" {{ $valorAtual === 'D' ? 'selected' : '' }}>D (Aceitável)</option>
                                    <option value="E" {{ $valorAtual === 'E' ? 'selected' : '' }}>E (Insuficiente)</option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            Salvar Avaliação do Supervisor
                        </button>
                    </div>
                </form>
            @else
                {{-- Visualização dos critérios do supervisor para Orientador e Aluno --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($criteriosFicha as $codigo => $titulo)
                        @php
                            $valorAtual = $estagio->avaliacao_supervisor[$codigo] ?? null;
                        @endphp
                        <div class="flex items-center justify-between gap-3 p-3 rounded-lg bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800">
                            <span class="text-xs font-medium text-slate-800 dark:text-slate-200">
                                <strong class="text-slate-500 dark:text-slate-400">{{ $codigo }}</strong> - {{ $titulo }}
                            </span>
                            @if($valorAtual)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg font-black text-xs
                                    {{ $valorAtual === 'A' ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' :
                                       ($valorAtual === 'B' ? 'bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300' :
                                       ($valorAtual === 'R' ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300' :
                                       ($valorAtual === 'D' ? 'bg-orange-100 dark:bg-orange-950/60 text-orange-700 dark:text-orange-300' :
                                        'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300'))) }}">
                                    {{ $valorAtual }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Painel 2: Avaliação do Orientador (Conceito do Relatório e Parecer) --}}
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 bg-slate-50/50 dark:bg-slate-800/30">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-200 dark:border-slate-700">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-indigo-600 text-[20px]">psychology</span>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">
                            Avaliação e Parecer do Professor Orientador
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Julgamento do relatório do estágio, análise da ficha de frequência e conceito final emitido pelo docente.
                    </p>
                </div>
                @if($estagio->avaliacao_orientador_em)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60">
                        Avaliado em {{ $estagio->avaliacao_orientador_em->format('d/m/Y H:i') }}
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200/60">
                        Aguardando avaliação
                    </span>
                @endif
            </div>

            @if($papel === 'orientador')
                {{-- Formulário exclusivo para o Professor Orientador --}}
                <form method="POST" action="{{ route('estagios.avaliacao.orientador', $estagio) }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Conceito da Avaliação do Relatório
                            </label>
                            <select name="nota" required class="w-full text-xs font-bold rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 py-2 px-3 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Selecione o conceito</option>
                                <option value="A" {{ $estagio->avaliacao_orientador_nota === 'A' ? 'selected' : '' }}>A - Excelente</option>
                                <option value="B" {{ $estagio->avaliacao_orientador_nota === 'B' ? 'selected' : '' }}>B - Bom</option>
                                <option value="C" {{ $estagio->avaliacao_orientador_nota === 'C' ? 'selected' : '' }}>C - Regular / Satisfatório</option>
                                <option value="D" {{ $estagio->avaliacao_orientador_nota === 'D' ? 'selected' : '' }}>D - Aceitável</option>
                                <option value="E" {{ $estagio->avaliacao_orientador_nota === 'E' ? 'selected' : '' }}>E - Insuficiente</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Parecer / Observações do Orientador
                            </label>
                            <textarea name="parecer" rows="3" maxlength="1000" placeholder="Insira o parecer sobre o desempenho do estágio, relatório e cumprimento das metas..."
                                      class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 py-2 px-3 focus:ring-blue-500 focus:border-blue-500">{{ $estagio->avaliacao_orientador_parecer }}</textarea>
                        </div>
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[16px]">verified</span>
                            Salvar Avaliação do Orientador
                        </button>
                    </div>
                </form>
            @else
                {{-- Visualização para Aluno e Supervisor --}}
                <div class="bg-white dark:bg-slate-900 rounded-lg p-4 border border-slate-200/80 dark:border-slate-800 space-y-3">
                    <div class="flex items-center gap-4">
                        <div>
                            <span class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Conceito do Relatório:</span>
                            @if($estagio->avaliacao_orientador_nota)
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg font-black text-sm bg-indigo-100 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300">
                                    Conceito {{ $estagio->avaliacao_orientador_nota }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400 italic">Pendente</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Professor Orientador:</span>
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                {{ $estagio->orientador->usuario->Nome }} {{ $estagio->orientador->siape ? '(SIAPE ' . $estagio->orientador->siape . ')' : '' }}
                            </span>
                        </div>
                    </div>
                    @if($estagio->avaliacao_orientador_parecer)
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 block mb-1">Parecer do Orientador:</span>
                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed italic">
                                "{{ $estagio->avaliacao_orientador_parecer }}"
                            </p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- Seção de Vinculação de Supervisor pelo Orientador --}}
    @if($papel === 'orientador' && $estagio->status === 'ativo' && empty($estagio->supervisor))
        <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 mb-1">Vincular Supervisor da Empresa</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Necessário para permitir envio e validação oficial de presenças.</p>
            <form method="POST" action="{{ route('estagios.supervisor.store', $estagio) }}" class="flex flex-col sm:flex-row gap-3 max-w-xl">
                @csrf
                <select name="supervisor_id" required class="flex-1 rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 py-2.5 px-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Selecione um supervisor</option>
                    @foreach($supervisoresDisponiveis as $supervisorDisponivel)
                        <option value="{{ $supervisorDisponivel->supervisor_ID }}">{{ $supervisorDisponivel->usuario->Nome }}{{ $supervisorDisponivel->empresa ? ' · ' . $supervisorDisponivel->empresa : '' }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Vincular
                </button>
            </form>
        </section>
    @endif

    {{-- Seção da Jornada do Estágio --}}
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-7 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 mb-1">Jornada do estágio</h2>
        @if($estagio->jornada)
            <p class="mt-2 text-sm text-slate-700 dark:text-slate-300 font-medium">
                {{ $estagio->jornada->horas_diarias }}h por dia · {{ $estagio->jornada->cargaSemanal() }}h por semana
            </p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Dias de atuação: {{ implode(', ', $estagio->jornada->dias_ativos_nomes) }}
            </p>
        @elseif($papel === 'supervisor' && $estagio->status === 'ativo')
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Defina a carga horária e os dias da semana em que o estudante atuará.</p>
            <form method="POST" action="{{ route('estagios.jornada.store', $estagio) }}" class="space-y-4">
                @csrf
                <div class="max-w-xs">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Carga horária diária (horas) *
                    </label>
                    <input type="number" name="horas_diarias" min="0.25" max="24" step="0.25" value="{{ old('horas_diarias', 6) }}" required
                           class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 py-2.5 px-3.5 text-sm focus:border-blue-500 focus:ring-blue-500" />
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Dias da semana *</span>
                    <div class="flex flex-wrap gap-x-5 gap-y-2">
                        @foreach(['segunda' => 'Segunda', 'terca' => 'Terça', 'quarta' => 'Quarta', 'quinta' => 'Quinta', 'sexta' => 'Sexta', 'sabado' => 'Sábado', 'domingo' => 'Domingo'] as $campo => $dia)
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" name="{{ $campo }}" value="1"
                                       @checked(old('horas_diarias') === null ? in_array($campo, ['segunda', 'terca', 'quarta', 'quinta', 'sexta'], true) : old($campo, false))
                                       class="rounded border-slate-300 dark:border-slate-700 text-blue-600 focus:ring-blue-500 dark:bg-slate-800" />
                                {{ $dia }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <p id="carga-semanal" class="text-sm font-semibold text-slate-700 dark:text-slate-300" aria-live="polite">Carga semanal: 30h</p>
                <div>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 text-xs font-semibold shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Definir jornada
                    </button>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400">O aluno poderá registrar presença usando a carga horária e os dias definidos aqui.</p>
            </form>
        @else
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                {{ $papel === 'aluno' ? 'A jornada ainda não foi definida pelo supervisor.' : 'A jornada ainda não foi definida.' }}
            </p>
        @endif
    </section>

    {{-- Formulário de Frequência para Aluno com Estágio Ativo (com ou sem jornada) --}}
    @if($papel === 'aluno' && $estagio->status === 'ativo')
        @if($estagio->jornada)
        <section class="grid gap-6 lg:grid-cols-3" aria-labelledby="titulo-calendario-presencas">
            <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 id="titulo-calendario-presencas" class="text-base font-bold text-slate-900 dark:text-slate-100">Calendário de presenças</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Consulte os dias da jornada e registre períodos encerrados.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="abrir-modal-presenca" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 px-3 py-2 text-xs font-semibold text-white transition-colors">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            Registrar presença
                        </button>
                        <button id="mes-anterior" type="button" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300">
                            <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                        </button>
                        <span id="mes-calendario" class="text-sm font-bold text-slate-800 dark:text-slate-200 px-3"></span>
                        <button id="proximo-mes" type="button" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300">
                            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-400 dark:text-slate-500 mb-2" aria-hidden="true">
                    <span>Dom</span><span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span><span>Sex</span><span>Sáb</span>
                </div>
                <div id="calendario-presencas" class="grid grid-cols-7 gap-2 text-center text-xs" role="grid" aria-label="Calendário de presenças">
                    {{-- Dias gerados via JS --}}
                </div>

                <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 border-t border-slate-100 dark:border-slate-800 pt-4 text-xs text-slate-500 dark:text-slate-400" aria-label="Legenda do calendário">
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 rounded border border-emerald-300 bg-emerald-200 dark:bg-emerald-950/60 dark:border-emerald-800 flex items-center justify-center text-[9px] font-bold text-emerald-950 dark:text-emerald-200">C</span>Comparecimento</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 rounded border border-rose-300 bg-rose-200 dark:bg-rose-950/60 dark:border-rose-800 flex items-center justify-center text-[9px] font-bold text-rose-950 dark:text-rose-200">F</span>Falta</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 rounded border border-amber-300 bg-amber-200 dark:bg-amber-950/60 dark:border-amber-800 flex items-center justify-center text-[9px] font-bold text-amber-950 dark:text-amber-200">L</span>Licença</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 rounded border border-slate-300 bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-[9px] font-bold text-slate-700 dark:text-slate-300">X</span>Feriado / Sáb / Dom</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 rounded border border-blue-300 bg-blue-200 dark:bg-blue-950/60 dark:border-blue-800"></span>Registro pessoal</span>
                </div>

                <script id="dados-calendario-presencas" type="application/json">@json($calendarData)</script>
            </div>

            <aside class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 mb-3">Histórico recente</h2>
                <div class="space-y-3">
                    @forelse($estagio->presencas->take(5) as $presencaRecente)
                        <div class="border-b border-slate-100 dark:border-slate-800 pb-3 last:border-0">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $presencaRecente->data->format('d/m/Y') }}</p>
                                <span class="text-xs font-semibold {{ $presencaRecente->cor_status }}">{{ $presencaRecente->modo === 'pessoal' ? 'Pessoal' : ($presencaRecente->status === 'pendente' ? 'Aguardando supervisor' : ucfirst($presencaRecente->status)) }}</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $estagioService->formatarMinutos($presencaRecente->minutos) }} atribuídas</p>
                            @if($presencaRecente->observacao)
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">{{ $presencaRecente->observacao }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="py-4 text-sm text-slate-500 dark:text-slate-400">Nenhuma presença registrada ainda.</p>
                    @endforelse
                </div>
                <div class="mt-5 space-y-2 border-t border-slate-100 dark:border-slate-800 pt-4">
                    <div class="flex items-center justify-between rounded-xl bg-emerald-50 dark:bg-emerald-950/40 px-3 py-2 text-xs font-semibold text-emerald-800 dark:text-emerald-300">
                        <span>Aprovadas</span>
                        <span>{{ $estagio->presencas->where('status', 'aprovada')->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-amber-50 dark:bg-amber-950/40 px-3 py-2 text-xs font-semibold text-amber-800 dark:text-amber-300">
                        <span>Aguardando aprovação</span>
                        <span>{{ $estagio->presencas->where('status', 'pendente')->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-blue-50 dark:bg-blue-950/40 px-3 py-2 text-xs font-semibold text-blue-800 dark:text-blue-300">
                        <span>Registros pessoais</span>
                        <span>{{ $estagio->presencas->where('modo', 'pessoal')->count() }}</span>
                    </div>
                </div>
            </aside>
        </section>

        <div id="modal-presenca" data-aberto-por-erro="{{ $errors->hasAny(['modo', 'data', 'observacao']) ? 'true' : 'false' }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-presenca">
            <div class="w-full max-w-lg rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-2xl">
                <div class="flex items-center justify-between mb-5">
                    <h2 id="titulo-modal-presenca" class="text-lg font-bold text-slate-900 dark:text-slate-100">Registrar presença</h2>
                    <button type="button" id="fechar-modal-presenca" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Fechar">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <p class="mb-4 rounded-xl border border-blue-200 dark:border-blue-900/60 bg-blue-50 dark:bg-blue-950/40 p-3 text-xs text-blue-900 dark:text-blue-300">
                    Registre a situação do dia conforme os códigos oficiais (<strong>C</strong> = Comparecimento, <strong>F</strong> = Falta, <strong>L</strong> = Licença, <strong>X</strong> = Feriado). Sábados e domingos colocam automaticamente <strong>X</strong>. Registre somente dias anteriores a hoje.
                </p>

                <form id="form-presenca" method="POST" action="{{ route('estagios.presencas.store', $estagio) }}" class="space-y-4">
                    @csrf

                    {{-- Seleção de Situação / Tipo de Frequência (C, F, L, X) --}}
                    <fieldset>
                        <legend class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                            Situação / Código da Frequência
                        </legend>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                            {{-- Comparecimento (C) --}}
                            <label class="opcao-tipo-presenca flex flex-col items-center justify-center p-3 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer text-center hover:bg-slate-50 dark:hover:bg-slate-800 transition-all has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/60 dark:has-[:checked]:bg-emerald-950/40 has-[:checked]:text-emerald-900 dark:has-[:checked]:text-emerald-200">
                                <input type="radio" name="tipo" value="comparecimento" @checked(old('tipo', 'comparecimento') === 'comparecimento') class="sr-only" onchange="atualizarFormPresenca('comparecimento')">
                                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300 flex items-center justify-center font-bold text-xs mb-1 font-mono">C</span>
                                <span class="text-xs font-bold block">Compareceu</span>
                                <span class="text-[10px] text-slate-400 dark:text-slate-500">Presença normal</span>
                            </label>

                            {{-- Falta (F) --}}
                            <label class="opcao-tipo-presenca flex flex-col items-center justify-center p-3 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer text-center hover:bg-slate-50 dark:hover:bg-slate-800 transition-all has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50/60 dark:has-[:checked]:bg-rose-950/40 has-[:checked]:text-rose-900 dark:has-[:checked]:text-rose-200">
                                <input type="radio" name="tipo" value="falta" @checked(old('tipo') === 'falta') class="sr-only" onchange="atualizarFormPresenca('falta')">
                                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300 flex items-center justify-center font-bold text-xs mb-1 font-mono">F</span>
                                <span class="text-xs font-bold block">Falta</span>
                                <span class="text-[10px] text-slate-400 dark:text-slate-500">Ausência no dia</span>
                            </label>

                            {{-- Licença (L) --}}
                            <label class="opcao-tipo-presenca flex flex-col items-center justify-center p-3 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer text-center hover:bg-slate-50 dark:hover:bg-slate-800 transition-all has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/60 dark:has-[:checked]:bg-amber-950/40 has-[:checked]:text-amber-900 dark:has-[:checked]:text-amber-200">
                                <input type="radio" name="tipo" value="licenca" @checked(old('tipo') === 'licenca') class="sr-only" onchange="atualizarFormPresenca('licenca')">
                                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300 flex items-center justify-center font-bold text-xs mb-1 font-mono">L</span>
                                <span class="text-xs font-bold block">Pedir Licença</span>
                                <span class="text-[10px] text-slate-400 dark:text-slate-500">Exige motivo</span>
                            </label>

                            {{-- Feriado (X) --}}
                            <label class="opcao-tipo-presenca flex flex-col items-center justify-center p-3 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer text-center hover:bg-slate-50 dark:hover:bg-slate-800 transition-all has-[:checked]:border-slate-500 has-[:checked]:bg-slate-100 dark:has-[:checked]:bg-slate-800 has-[:checked]:text-slate-900 dark:has-[:checked]:text-slate-100">
                                <input type="radio" name="tipo" value="feriado" @checked(old('tipo') === 'feriado') class="sr-only" onchange="atualizarFormPresenca('feriado')">
                                <span class="w-7 h-7 rounded-lg bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300 flex items-center justify-center font-bold text-xs mb-1 font-mono">X</span>
                                <span class="text-xs font-bold block">Feriado</span>
                                <span class="text-[10px] text-slate-400 dark:text-slate-500">Sem expediente</span>
                            </label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Modo de registro</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-start gap-2 rounded-xl border border-blue-200 dark:border-blue-900/60 bg-blue-50 dark:bg-blue-950/40 p-3 text-xs text-blue-950 dark:text-blue-200">
                                <input type="radio" name="modo" value="pessoal" @checked(old('modo', $estagio->supervisor_id ? 'oficial' : 'pessoal') === 'pessoal') required class="mt-0.5 border-blue-300 text-blue-700" />
                                <span><strong class="block text-sm">Não oficial</strong>Somente para seu controle. Não é enviado ao supervisor.</span>
                            </label>
                            <label class="flex items-start gap-2 rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-xs {{ $estagio->supervisor_id ? 'cursor-pointer text-slate-900 dark:text-slate-100' : 'bg-slate-50 dark:bg-slate-800 text-slate-400' }}">
                                <input type="radio" name="modo" value="oficial" @checked(old('modo', $estagio->supervisor_id ? 'oficial' : 'pessoal') === 'oficial') @disabled(! $estagio->supervisor_id) required class="mt-0.5 border-slate-300 text-blue-600" />
                                <span><strong class="block text-sm">Oficial</strong>Enviado ao supervisor para validar ou recusar.
                                    @unless($estagio->supervisor_id)<span class="mt-1 block text-amber-700 dark:text-amber-400">O orientador precisa atribuir um supervisor ao estágio.</span>@endunless
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <div>
                        <label for="data-presenca" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Data da ocorrência</label>
                        <input id="data-presenca" type="date" name="data" min="{{ $estagio->data_inicio->toDateString() }}" max="{{ min($estagio->data_fim->toDateString(), today()->subDay()->toDateString()) }}" value="{{ old('data') }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="mt-1 block text-xs font-normal text-slate-400">Escolha um dia útil anterior a hoje. Sábados e domingos já recebem X automaticamente.</span>
                    </div>

                    <div id="info-carga-presenca" class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3 text-xs text-slate-600 dark:text-slate-400 flex items-center justify-between">
                        <span>Carga atribuída: <strong id="valor-carga-atribuida" class="text-slate-900 dark:text-slate-100">{{ $estagio->jornada->horas_diarias }}h (Código: C)</strong></span>
                        <span class="text-[11px] text-slate-400 font-mono">Ficha de Frequência</span>
                    </div>

                    <div>
                        <label id="label-observacao-presenca" for="observacao-presenca" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Observação (opcional)
                        </label>
                        <textarea id="observacao-presenca" name="observacao" rows="3" maxlength="500" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Insira detalhes ou observações adicionais...">{{ old('observacao') }}</textarea>
                        <span id="ajuda-motivo-licenca" class="hidden text-xs text-amber-600 dark:text-amber-400 mt-1 font-semibold block">
                            * No pedido de licença é obrigatório informar o motivo (ex: atestado médico, licença luto, etc.).
                        </span>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" id="cancelar-modal-presenca" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">Cancelar</button>
                        <button type="submit" id="btn-submit-presenca" class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white">Registrar</button>
                    </div>
                </form>

                <script>
                    function atualizarFormPresenca(tipo) {
                        const labelObs = document.getElementById('label-observacao-presenca');
                        const txtObs = document.getElementById('observacao-presenca');
                        const ajudaLicenca = document.getElementById('ajuda-motivo-licenca');
                        const infoCarga = document.getElementById('valor-carga-atribuida');
                        const btnSubmit = document.getElementById('btn-submit-presenca');
                        const horasDiarias = '{{ $estagio->jornada->horas_diarias }}h';

                        if (tipo === 'licenca') {
                            if (labelObs) labelObs.innerHTML = 'Motivo da Licença <span class="text-rose-500 font-bold">* (obrigatório)</span>';
                            if (txtObs) {
                                txtObs.required = true;
                                txtObs.placeholder = 'Descreva obrigatoriamente o motivo do pedido de licença...';
                            }
                            if (ajudaLicenca) ajudaLicenca.classList.remove('hidden');
                            if (infoCarga) infoCarga.textContent = '0h (Código: L)';
                            if (btnSubmit) btnSubmit.textContent = 'Enviar Pedido de Licença';
                        } else if (tipo === 'falta') {
                            if (labelObs) labelObs.textContent = 'Observação / Justificativa da Falta (opcional)';
                            if (txtObs) {
                                txtObs.required = false;
                                txtObs.placeholder = 'Motivo ou observação da falta (opcional)...';
                            }
                            if (ajudaLicenca) ajudaLicenca.classList.add('hidden');
                            if (infoCarga) infoCarga.textContent = '0h (Código: F)';
                            if (btnSubmit) btnSubmit.textContent = 'Registrar Falta';
                        } else if (tipo === 'feriado') {
                            if (labelObs) labelObs.textContent = 'Nome do Feriado / Observação (opcional)';
                            if (txtObs) {
                                txtObs.required = false;
                                txtObs.placeholder = 'Ex: Feriado Municipal, Recesso Institucional, etc...';
                            }
                            if (ajudaLicenca) ajudaLicenca.classList.add('hidden');
                            if (infoCarga) infoCarga.textContent = '0h (Código: X)';
                            if (btnSubmit) btnSubmit.textContent = 'Registrar Feriado';
                        } else {
                            if (labelObs) labelObs.textContent = 'Observação (opcional)';
                            if (txtObs) {
                                txtObs.required = false;
                                txtObs.placeholder = 'Insira detalhes ou observações adicionais...';
                            }
                            if (ajudaLicenca) ajudaLicenca.classList.add('hidden');
                            if (infoCarga) infoCarga.textContent = horasDiarias + ' (Código: C)';
                            if (btnSubmit) btnSubmit.textContent = 'Registrar Comparecimento';
                        }
                    }

                    document.addEventListener('DOMContentLoaded', () => {
                        const selecionado = document.querySelector('input[name="tipo"]:checked');
                        if (selecionado) {
                            atualizarFormPresenca(selecionado.value);
                        }
                    });
                </script>
            </div>
        </div>
    @endif

    {{-- Lista de Frequências e Presenças --}}
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-[20px]">fact_check</span>
                Registros de Frequência do Aluno
            </h2>
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $estagio->presencas->count() }} lançamento(s)</span>
        </div>

        @if($estagio->presencas->isEmpty())
            <div class="p-10 text-center text-slate-500 dark:text-slate-400 text-sm">
                Nenhum registro de frequência lançado para este estágio até o momento.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/80">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Data</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Código / Tipo</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Horas</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Modo</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
                            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Observação / Motivo</th>
                            @if($papel === 'supervisor')
                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Ações de Validação</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($estagio->presencas as $presenca)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-slate-900 dark:text-slate-100">{{ $presenca->data->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $presenca->tipo_badge_class }}">
                                        <span class="font-mono text-sm">{{ $presenca->codigo }}</span>
                                        <span>{{ $presenca->tipo_formatado }}</span>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-700 dark:text-slate-300">{{ $presenca->horas_formatadas ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400 capitalize">{{ $presenca->modo }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold
                                        {{ $presenca->status === 'aprovada'
                                            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400'
                                            : ($presenca->status === 'recusada'
                                                ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400'
                                                : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400') }}">
                                        {{ ucfirst($presenca->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                                    @if($presenca->observacao)
                                        <p class="{{ $presenca->tipo === 'licenca' ? 'font-semibold text-amber-800 dark:text-amber-300' : '' }}">
                                            @if($presenca->tipo === 'licenca') <span class="font-bold">Motivo:</span> @endif
                                            {{ $presenca->observacao }}
                                        </p>
                                    @endif
                                    @if($presenca->parecer_supervisor)
                                        <p class="text-rose-600 dark:text-rose-400 mt-0.5">Parecer: {{ $presenca->parecer_supervisor }}</p>
                                    @endif
                                </td>
                                @if($papel === 'supervisor')
                                    <td class="px-5 py-3.5 text-right">
                                        @if($presenca->status === 'pendente')
                                            <div class="inline-flex items-center gap-1.5 justify-end">
                                                <form method="POST" action="{{ route('presencas.aprovar', $presenca) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                                        Aprovar
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('presencas.recusar', $presenca) }}" class="inline-flex items-center gap-1">
                                                    @csrf
                                                    <input name="parecer_supervisor" maxlength="500" required placeholder="Motivo" class="w-28 rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 text-xs py-1 px-2" />
                                                    <button type="submit" class="px-3 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                                        Recusar
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Avaliado</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>

@if($papel === 'supervisor' && ! $estagio->jornada && $estagio->status === 'ativo')
<script>
    const horasDiarias = document.querySelector('input[name="horas_diarias"]');
    const checkboxesDias = document.querySelectorAll('input[type="checkbox"][name]');
    const cargaSemanal = document.getElementById('carga-semanal');
    const atualizarCarga = () => {
        const diasSelecionados = [...checkboxesDias].filter((checkbox) => checkbox.checked).length;
        cargaSemanal.textContent = `Carga semanal: ${(Number(horasDiarias.value || 0) * diasSelecionados).toFixed(2).replace(/\.00$/, '')}h`;
    };
    horasDiarias?.addEventListener('input', atualizarCarga);
    checkboxesDias.forEach((checkbox) => checkbox.addEventListener('change', atualizarCarga));
</script>
@endif
@if($papel === 'aluno' && $estagio->jornada && $estagio->status === 'ativo')
    <script src="/js/calendario-presencas.js?v=2" defer></script>
@endif
@endsection


