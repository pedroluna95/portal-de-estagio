@extends('layouts.app')

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" id="tutorial-app">
    {{-- Hero com Gradiente e Barra de Progresso --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 text-white p-6 sm:p-10 shadow-xl shadow-blue-500/10">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold text-blue-100 mb-4">
                <span class="material-symbols-outlined text-[16px]">school</span>
                Guia Oficial e Interativo — Portal de Estágio NEXO
            </div>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight mb-3">Trilha Completa do Estágio</h1>
            <p class="text-blue-100 text-base sm:text-lg leading-relaxed">
                7 etapas para você completar e formalizar, cumprir e concluir seu estágio com tranquilidade e acompanhamento de progresso.
            </p>

            {{-- Painel de Progresso Geral --}}
            <div class="mt-6 p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm font-semibold">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-emerald-300">task_alt</span>
                        <span id="progresso-texto">Carregando progresso...</span>
                    </span>
                    <span id="progresso-porcentagem" class="px-2.5 py-0.5 bg-white/20 rounded-lg text-xs font-bold font-mono">0%</span>
                </div>

                {{-- Barra visual de progresso --}}
                <div class="w-full bg-black/20 rounded-full h-3 p-0.5 overflow-hidden">
                    <div id="progresso-barra" class="bg-gradient-to-r from-emerald-400 to-teal-300 h-full rounded-full transition-all duration-500 ease-out" style="width: 0%;"></div>
                </div>

                {{-- Stepper das 7 Etapas Clicáveis no Topo --}}
                <div class="flex items-center justify-between gap-1 pt-1 overflow-x-auto pb-1 sm:pb-0">
                    @for ($i = 1; $i <= 7; $i++)
                        <button type="button"
                                onclick="abrirEtapa({{ $i }})"
                                id="stepper-dot-{{ $i }}"
                                title="Etapa {{ $i }}"
                                class="stepper-dot flex items-center justify-center w-8 h-8 rounded-xl text-xs font-bold transition-all shrink-0 border border-white/30 bg-white/10 text-white hover:bg-white/25 hover:scale-105">
                            {{ $i }}
                        </button>
                    @endfor
                </div>
            </div>
        </div>
        {{-- Detalhe visual de fundo --}}
        <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    {{-- ========================================================================= --}}
    {{-- SEÇÃO 1: VISÃO GERAL (CARDS CLICÁVEIS)                                     --}}
    {{-- ========================================================================= --}}
    <div id="secao-visao-geral" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-800 pb-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">route</span>
                    Etapas da Trilha
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    Clique em qualquer etapa abaixo para ler as orientações detalhadas e marcar seu progresso.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Concluída
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 dark:bg-slate-600"></span> Pendente
                </span>
            </div>
        </div>

        {{-- Grid das 7 Etapas Clicáveis --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {{-- Card Etapa 1 --}}
            <div onclick="abrirEtapa(1)"
                 id="card-etapa-1"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(1)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-500/60 transition-all duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">lightbulb</span>
                        </div>
                        <span id="badge-status-1" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-1 block">Etapa 01</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors mb-2">
                        Conceito de Estágio
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Ato educativo escolar supervisionado regulamentado pela Lei nº 11.788/2008 que prepara o estudante para a vivência profissional real.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-blue-600 dark:text-blue-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Explorar detalhes da etapa <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>

            {{-- Card Etapa 2 --}}
            <div onclick="abrirEtapa(2)"
                 id="card-etapa-2"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(2)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-purple-500 dark:hover:border-purple-500/60 transition-all duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">category</span>
                        </div>
                        <span id="badge-status-2" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400 mb-1 block">Etapa 02</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors mb-2">
                        Tipos de Estágio
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Entenda as diferenças entre estágio obrigatório e não obrigatório, além das modalidades de estágio interno e externo.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-purple-600 dark:text-purple-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Explorar detalhes da etapa <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>

            {{-- Card Etapa 3 --}}
            <div onclick="abrirEtapa(3)"
                 id="card-etapa-3"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(3)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-500/60 transition-all duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">table_chart</span>
                        </div>
                        <span id="badge-status-3" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-1 block">Etapa 03</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors mb-2">
                        Carga Horária e Equivalências
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Tabela completa com 23 atividades reconhecidas para composição da prática profissional em 4 cursos técnicos.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-amber-600 dark:text-amber-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Consultar tabela de cursos <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>

            {{-- Card Etapa 4 --}}
            <div onclick="abrirEtapa(4)"
                 id="card-etapa-4"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(4)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-500/60 transition-all duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">domain</span>
                        </div>
                        <span id="badge-status-4" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-1 block">Etapa 04</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors mb-2">
                        Empresas Parceiras e Convênios
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Passo a passo detalhado para consultar empresas conveniadas e formalizar novos convênios junto à DIEMP.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Ver passo a passo de convênio <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>

            {{-- Card Etapa 5 --}}
            <div onclick="abrirEtapa(5)"
                 id="card-etapa-5"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(5)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-indigo-500 dark:hover:border-indigo-500/60 transition-all duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">description</span>
                        </div>
                        <span id="badge-status-5" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-1 block">Etapa 05</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors mb-2">
                        Documentação Inicial Necessária
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Orientações essenciais sobre o Termo de Compromisso de Estágio (TCE) e o Plano de Atividades antes do início prático.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Ver documentos exigidos <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>

            {{-- Card Etapa 6 --}}
            <div onclick="abrirEtapa(6)"
                 id="card-etapa-6"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(6)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-cyan-500 dark:hover:border-cyan-500/60 transition-all duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">calendar_month</span>
                        </div>
                        <span id="badge-status-6" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400 mb-1 block">Etapa 06</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors mb-2">
                        Controle e Lançamento de Presenças
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Como registrar sua frequência diária com os códigos padronizados (C, F, L, X) e validar horas trabalhadas.
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Ver legenda dos códigos <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>

            {{-- Card Etapa 7 --}}
            <div onclick="abrirEtapa(7)"
                 id="card-etapa-7"
                 role="button"
                 tabindex="0"
                 onkeydown="if(event.key === 'Enter') abrirEtapa(7)"
                 class="etapa-card group relative flex flex-col justify-between rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-500/60 transition-all duration-200 cursor-pointer md:col-span-2 lg:col-span-3">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[26px]">task_alt</span>
                        </div>
                        <span id="badge-status-7" class="badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> Pendente
                        </span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-1 block">Etapa 07</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors mb-2">
                        Conclusão e Relatório Final
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-4xl">
                        Apresentação dos relatórios finais, comprovantes de carga horária, assinaturas do orientador/supervisor e downloads dos modelos oficiais (.xlsx e .docx).
                    </p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                    <span class="flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Ver orientações finais e modelos de download <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Clique para abrir</span>
                </div>
            </div>
        </div>

        {{-- Banner de Ação Final --}}
        <div class="rounded-3xl bg-slate-900 text-white p-8 sm:p-10 text-center relative overflow-hidden shadow-lg mt-8">
            <div class="relative z-10 max-w-2xl mx-auto">
                <h3 class="text-2xl sm:text-3xl font-black mb-3">Tudo pronto para dar o próximo passo?</h3>
                <p class="text-slate-300 text-sm sm:text-base mb-6">
                    Consulte as empresas conveniadas para encontrar oportunidades ou acesse seu painel para acompanhar seus registros de estágio.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="/empresas" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition-colors">
                        Ver Empresas Conveniadas
                    </a>
                    <a href="/dashboard" class="px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-semibold transition-colors">
                        Acessar Minha Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- SEÇÃO 2: VISÃO DETALHADA DA ETAPA SELECIONADA                             --}}
    {{-- ========================================================================= --}}
    <div id="secao-detalhe-etapa" class="hidden space-y-6">
        {{-- Barra de Navegação Superior da Etapa --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <button type="button"
                    onclick="voltarVisaoGeral()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs sm:text-sm font-semibold transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Voltar à Visão Geral
            </button>

            {{-- Stepper Rápido --}}
            <div class="flex items-center gap-1.5 overflow-x-auto py-1">
                @for ($i = 1; $i <= 7; $i++)
                    <button type="button"
                            onclick="abrirEtapa({{ $i }})"
                            id="nav-pill-{{ $i }}"
                            class="nav-pill px-3 py-1.5 rounded-xl text-xs font-semibold transition-all shrink-0 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                        Etapa {{ $i }}
                    </button>
                @endfor
            </div>

            {{-- Botão Principal de Conclusão da Etapa --}}
            <button type="button"
                    id="btn-concluir-topo"
                    onclick="toggleConclusaoEtapaAtual()"
                    class="btn-toggle-conclusao inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-sm shrink-0">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span class="btn-texto">Marcar como concluída</span>
            </button>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 1                                      --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-1" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">lightbulb</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Etapa 01</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Conceito de Estágio</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-1" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Texto Resumido --}}
                <div class="p-5 rounded-2xl bg-blue-50/60 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/50">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-blue-800 dark:text-blue-300 mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Texto Resumido
                    </h3>
                    <p class="text-sm sm:text-base text-blue-900 dark:text-blue-200 leading-relaxed font-medium">
                        O estágio é um ato educativo escolar supervisionado que prepara o estudante para o ambiente produtivo, permitindo colocar em prática as competências adquiridas durante sua formação. É regulamentado pela Lei nº 11.788/2008 e faz parte do projeto pedagógico do curso.
                    </p>
                </div>

                {{-- Explicação Detalhada --}}
                <div class="space-y-4 text-slate-700 dark:text-slate-300 leading-relaxed text-sm sm:text-base">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600">menu_book</span>
                        Explicação Detalhada & Fundamentos
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40">
                            <div class="flex items-center gap-2 font-semibold text-slate-900 dark:text-slate-100 mb-1">
                                <span class="material-symbols-outlined text-blue-600 text-[20px]">psychology</span>
                                Aplicação Prática do Saber
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                O estágio constitui uma oportunidade privilegiada de aplicar, no mundo real, os conhecimentos técnicos e teóricos adquiridos nas salas de aula e laboratórios.
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40">
                            <div class="flex items-center gap-2 font-semibold text-slate-900 dark:text-slate-100 mb-1">
                                <span class="material-symbols-outlined text-blue-600 text-[20px]">engineering</span>
                                Atividades Alinhadas ao Curso
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                O estudante deve exercer atividades estritamente conexas à sua área de formação e ao projeto pedagógico do curso técnico matriculado.
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40">
                            <div class="flex items-center gap-2 font-semibold text-slate-900 dark:text-slate-100 mb-1">
                                <span class="material-symbols-outlined text-blue-600 text-[20px]">supervised_user_circle</span>
                                Supervisão e Acompanhamento
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                Todo estágio exige necessariamente orientação docente (professor orientador no CEFET/RJ) e acompanhamento diário de um profissional qualificado (supervisor no local concedente).
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40">
                            <div class="flex items-center gap-2 font-semibold text-slate-900 dark:text-slate-100 mb-1">
                                <span class="material-symbols-outlined text-blue-600 text-[20px]">verified_user</span>
                                Formalização e Conformidade Legal
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                É indispensável cumprir a carga horária estabelecida, assinar o Termo de Compromisso de Estágio (TCE), o Plano de Atividades e registrar assiduamente a frequência.
                            </p>
                        </div>
                    </div>

                    {{-- Destaque Crítico --}}
                    <div class="p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 text-amber-900 dark:text-amber-200 mt-6">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 text-[24px] shrink-0 mt-0.5">warning</span>
                            <div>
                                <h4 class="font-bold text-sm sm:text-base mb-1">Atenção: Estágio não é mero emprego</h4>
                                <p class="text-xs sm:text-sm leading-relaxed text-amber-800 dark:text-amber-300">
                                    Estágio <strong>não significa simplesmente trabalhar em uma empresa</strong>. Ele possui finalidade essencialmente educativa e pedagógica, devendo contribuir diretamente para o desenvolvimento profissional do estudante e para a consolidação do perfil do egresso do CEFET/RJ. Atividades que fujam ao escopo do curso técnico descaracterizam o ato educativo.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 2                                      --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-2" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">category</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400">Etapa 02</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Tipos de Estágio</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-2" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Texto Resumido --}}
                <div class="p-5 rounded-2xl bg-purple-50/60 dark:bg-purple-950/30 border border-purple-100 dark:border-purple-900/50">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-purple-800 dark:text-purple-300 mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Texto Resumido
                    </h3>
                    <p class="text-sm sm:text-base text-purple-900 dark:text-purple-200 leading-relaxed font-medium">
                        O estágio pode ser obrigatório ou não obrigatório, conforme as exigências do projeto pedagógico do curso.
                    </p>
                </div>

                {{-- Os Dois Tipos Separadamente --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                        <span class="material-symbols-outlined text-purple-600">view_column</span>
                        Modalidades Curriculares
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Obrigatório --}}
                        <div class="p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-900/80 bg-purple-50/30 dark:bg-purple-950/20 space-y-3">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-purple-600 text-white">
                                1. Estágio Obrigatório
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-slate-100">Requisito Curricular para Diplomação</h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                É aquele definido no Projeto Pedagógico do Curso (PPC) como <strong>requisito curricular indispensável para a obtenção do diploma</strong>. Seu cumprimento é mandatório para a colação de grau, devendo respeitar a carga horária mínima, os prazos regulamentares e toda a documentação comprobatória exigida pela instituição.
                            </p>
                            <p class="text-xs text-purple-700 dark:text-purple-300 font-semibold">
                                Possui procedimentos formais e prazos estritos para início e homologação, inclusive quando realizado em empresas externas conveniadas.
                            </p>
                        </div>

                        {{-- Não Obrigatório --}}
                        <div class="p-6 rounded-2xl border-2 border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 space-y-3">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-slate-700 text-white dark:bg-slate-700">
                                2. Estágio Não Obrigatório
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-slate-100">Atividade Optativa de Enriquecimento</h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                É uma atividade facultativa, desenvolvida por iniciativa do estudante para ampliar seus conhecimentos, antecipar vivências de mercado e enriquecer seu currículo profissional.
                            </p>
                            <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 text-xs text-amber-800 dark:text-amber-300 font-medium">
                                <strong>Importante:</strong> O estágio não obrigatório <strong>não substitui automaticamente</strong> as exigências, relatórios e carga horária do estágio obrigatório curricular.
                            </div>
                        </div>
                    </div>

                    {{-- Onde o estágio pode acontecer? --}}
                    <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 space-y-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600">location_on</span>
                            Onde o estágio pode acontecer?
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            É fundamental diferenciar a <strong>natureza curricular</strong> (obrigatório vs não obrigatório) do <strong>local de realização</strong> (interno vs externo):
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-2">
                                <div class="flex items-center gap-2 font-bold text-blue-600 dark:text-blue-400">
                                    <span class="material-symbols-outlined">apartment</span>
                                    Estágio Interno
                                </div>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    Realizado dentro da própria estrutura do CEFET/RJ, ocorrendo em laboratórios técnicos, setores administrativos ou projetos institucionais, mediante prévia disponibilidade de vagas e autorização formal da coordenação.
                                </p>
                            </div>

                            <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-2">
                                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-400">
                                    <span class="material-symbols-outlined">domain</span>
                                    Estágio Externo
                                </div>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    Realizado em empresas privadas, indústrias, órgãos públicos ou ONGs conveniadas com o CEFET/RJ, observando estritamente os requisitos de convênio vigente e formalização de TCE.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 3 (TABELA DOS 4 CURSOS)                --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-3" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">table_chart</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Etapa 03</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Carga Horária e Equivalências</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-3" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Explicação Complementar --}}
                <div class="p-5 rounded-2xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/50 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Composição da Prática Profissional
                    </h3>
                    <p class="text-xs sm:text-sm text-amber-950 dark:text-amber-200 leading-relaxed font-medium">
                        A prática profissional pode ser composta por diferentes atividades acadêmicas e profissionais reconhecidas pelo CEFET/RJ, conforme os limites e critérios previstos para cada curso:
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1 text-xs font-medium">
                        <span class="px-2.5 py-1 rounded-lg bg-white/60 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200">Estágio supervisionado</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/60 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200">Projetos de ensino, extensão e pesquisa</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/60 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200">Monitorias técnicas</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/60 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200">Visitas técnicas</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/60 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200">Participação em eventos</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/60 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200">Publicações científicas</span>
                    </div>
                    <p class="text-xs text-amber-900/80 dark:text-amber-300/80">
                        * Nem todas as atividades são aceitas em todos os cursos. É indispensável apresentar documentação comprobatória oficial para validação da carga horária.
                    </p>
                </div>

                {{-- Seletor de Cursos (4 Abas) --}}
                <div class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                            <span class="material-symbols-outlined text-amber-600">tune</span>
                            Selecione o Curso para Consultar a Tabela Completa (23 Atividades):
                        </h3>
                    </div>

                    {{-- Abas dos Cursos --}}
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
                        <button type="button"
                                onclick="selecionarCurso('telecom')"
                                id="tab-curso-telecom"
                                class="tab-curso px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold border transition-all text-center flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">settings_input_antenna</span>
                            Telecomunicações
                        </button>

                        <button type="button"
                                onclick="selecionarCurso('enfermagem')"
                                id="tab-curso-enfermagem"
                                class="tab-curso px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold border transition-all text-center flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">medical_services</span>
                            Enfermagem
                        </button>

                        <button type="button"
                                onclick="selecionarCurso('informatica')"
                                id="tab-curso-informatica"
                                class="tab-curso px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold border transition-all text-center flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">terminal</span>
                            Informática
                        </button>

                        <button type="button"
                                onclick="selecionarCurso('automacao')"
                                id="tab-curso-automacao"
                                class="tab-curso px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold border transition-all text-center flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">precision_manufacturing</span>
                            Automação Ind.
                        </button>
                    </div>

                    {{-- Legenda da Tabela --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/40 p-3 rounded-xl border border-slate-200/60 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40">Prática não adotada</span>
                                = Não pontua para este curso
                            </span>
                            <span class="inline-flex items-center gap-1 font-mono font-bold text-slate-700 dark:text-slate-300">
                                "—"
                            </span>
                            <span>= Sem valor fixado no documento original</span>
                        </div>
                        <span class="font-medium text-slate-600 dark:text-slate-300">* Todos os valores representam horas</span>
                    </div>

                    {{-- Tabela Responsiva com as 23 Atividades --}}
                    <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-slate-100 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 uppercase tracking-wider text-[11px] font-bold border-b border-slate-200 dark:border-slate-700">
                                    <th class="py-3 px-4 w-12 text-center">#</th>
                                    <th class="py-3 px-4">Atividade Considerada</th>
                                    <th class="py-3 px-4 w-40 text-center">C.H. Mínima</th>
                                    <th class="py-3 px-4 w-40 text-center">C.H. Máxima</th>
                                </tr>
                            </thead>
                            <tbody id="tabela-atividades-corpo" class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                                {{-- Populado via JavaScript com os 23 registros exatos --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 4                                      --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-4" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">domain</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Etapa 04</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Empresas Parceiras e Convênios</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-4" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Texto Resumido --}}
                <div class="p-5 rounded-2xl bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/50">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-300 mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Texto Resumido
                    </h3>
                    <p class="text-sm sm:text-base text-emerald-900 dark:text-emerald-200 leading-relaxed font-medium">
                        Para realizar estágio obrigatório externamente, em uma empresa, é necessário verificar se ela possui convênio vigente com o CEFET/RJ. Caso ainda não exista convênio, a empresa deverá realizar o procedimento de formalização antes do início do estágio.
                    </p>
                </div>

                {{-- Explicação Detalhada do Convênio --}}
                <div class="space-y-4 text-slate-700 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600">handshake</span>
                        O que é o Convênio e o Papel da DIEMP
                    </h3>
                    <p>
                        O convênio é um acordo formal celebrado entre o CEFET/RJ e a pessoa jurídica concedente que autoriza a realização de estágios de estudantes em suas dependências nas condições pactuadas. Todo o procedimento é centralizado institucionalmente na <strong>Divisão de Estágios e Empregos (DIEMP)</strong>.
                    </p>

                    {{-- 4 Passos para Conveniar uma Empresa --}}
                    <div class="space-y-4 mt-6">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-base">Passo a Passo para Conveniar uma Empresa:</h4>

                        {{-- Passo 1 --}}
                        <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex flex-col sm:flex-row gap-4 items-start">
                            <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">1</span>
                            <div class="space-y-2 flex-1">
                                <h5 class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">Verificação Prévia</h5>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                    Antes de iniciar qualquer procedimento, é necessário consultar a lista de empresas conveniadas do CEFET/RJ para verificar se a organização já possui convênio ativo. A validade padrão estabelecida para o convênio é de <strong>5 (cinco) anos</strong>.
                                </p>
                                <div class="pt-1 flex flex-wrap gap-2">
                                    <a href="/empresas" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">search</span> Consultar Catálogo NEXO
                                    </a>
                                    <a href="https://www.cefet-rj.br/index.php/estagio-emprego-lista-empresas-conveniadas" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">open_in_new</span> Lista Oficial CEFET/RJ
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Passo 2 --}}
                        <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex flex-col sm:flex-row gap-4 items-start">
                            <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">2</span>
                            <div class="space-y-2 flex-1">
                                <h5 class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">Separação da Documentação da Empresa</h5>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                    Caso a empresa não conste na lista ou o convênio esteja expirado, ela deverá reunir o dossiê:
                                </p>
                                <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm text-slate-700 dark:text-slate-300 pl-1">
                                    <li><strong>Termo de Convênio:</strong> baixar o modelo oficial disponibilizado pelo CEFET/RJ (formato Word), preencher integralmente todos os dados cadastrais, assinar e carimbar. <em>Importante: não colocar data no documento</em>.</li>
                                    <li><strong>Contrato Social:</strong> cópia simples do contrato social da empresa ou estatuto/ato constitutivo com a última alteração contratual consolidada.</li>
                                    <li><strong>Comprovante de CNPJ:</strong> comprovante de inscrição e de situação cadastral no CNPJ emitido no site da Receita Federal.</li>
                                </ul>
                                <div class="pt-1">
                                    <a href="https://cefet-rj.br/index.php/estagio-emprego-empresa" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">file_download</span> Acessar Página Oficial de Convênios CEFET/RJ
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Passo 3 --}}
                        <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex flex-col sm:flex-row gap-4 items-start">
                            <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">3</span>
                            <div class="space-y-2 flex-1">
                                <h5 class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">Envio da Documentação</h5>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                    Todos os documentos devem ser digitalizados em formato legível e enviados diretamente ao endereço oficial da Divisão de Estágios:
                                </p>
                                <div class="pt-1">
                                    <a href="mailto:convenio.diemp@grupo.cefet-rj.br" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">mail</span>
                                        Enviar E-mail para: convenio.diemp@grupo.cefet-rj.br
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Passo 4 --}}
                        <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex flex-col sm:flex-row gap-4 items-start">
                            <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">4</span>
                            <div class="space-y-2 flex-1">
                                <h5 class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">Análise e Publicação</h5>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                    A DIEMP analisará a regularidade jurídica dos documentos. A empresa e o estudante <strong>devem aguardar a publicação e formalização do convênio</strong> antes de iniciar qualquer atividade de estágio que dependa dele.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 5                                      --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-5" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">description</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Etapa 05</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Documentação Inicial Necessária</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-5" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Texto Resumido --}}
                <div class="p-5 rounded-2xl bg-indigo-50/60 dark:bg-indigo-950/30 border border-indigo-100 dark:border-indigo-900/50">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-800 dark:text-indigo-300 mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Texto Resumido
                    </h3>
                    <p class="text-sm sm:text-base text-indigo-900 dark:text-indigo-200 leading-relaxed font-medium">
                        Para iniciar um estágio, é necessário providenciar a documentação que formaliza a relação entre o estudante, a instituição de ensino e a organização concedente.
                    </p>
                </div>

                {{-- Explicação Detalhada --}}
                <div class="space-y-6 text-slate-700 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-3">
                            <div class="flex items-center gap-2 font-bold text-indigo-600 dark:text-indigo-400 text-base">
                                <span class="material-symbols-outlined">contract</span>
                                1. Termo de Compromisso de Estágio (TCE)
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                É o instrumento jurídico que formaliza o estágio e estabelece todas as condições sob as quais ele ocorrerá. Define com precisão as partes envolvidas, vigência, jornada diária/semanal, condições de remuneração (se houver), seguro contra acidentes pessoais e responsabilidades institucionais.
                            </p>
                            <div class="text-xs text-indigo-700 dark:text-indigo-300 font-semibold bg-indigo-50 dark:bg-indigo-950/40 p-3 rounded-xl">
                                Deve estar devidamente assinado por estudante, supervisor da empresa e orientador do CEFET antes do primeiro dia de trabalho.
                            </div>
                        </div>

                        <div class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-3">
                            <div class="flex items-center gap-2 font-bold text-indigo-600 dark:text-indigo-400 text-base">
                                <span class="material-symbols-outlined">assignment</span>
                                2. Plano de Atividades
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                É o documento que descreve detalhadamente as tarefas práticas que o estudante executará na empresa concedente. Sua finalidade é demonstrar a correlação pedagógica entre as atividades propostas e o curso técnico.
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                                Alguns modelos de TCE já incorporam o Plano de Atividades ao próprio texto; em outros, trata-se de documento anexo. O orientador deve validar as atividades antes do início.
                            </p>
                        </div>
                    </div>

                    {{-- Área de Downloads de Documentos Oficiais --}}
                    <div class="pt-4 space-y-3">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-base flex items-center gap-2">
                            <span class="material-symbols-outlined text-indigo-600">download_for_offline</span>
                            Modelos e Documentos Oficiais Disponíveis
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                            Acesse os modelos homologados pela instituição para formalização de estágio:
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <a href="https://cefet-rj.br/index.php/estagio-emprego-empresa" target="_blank" rel="noopener noreferrer" class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all flex items-center gap-3 group">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined">open_in_new</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-slate-100 group-hover:text-blue-600 transition-colors">Termo de Compromisso & Plano (DIEMP)</div>
                                    <div class="text-[11px] text-slate-500">Página oficial de modelos institucionais</div>
                                </div>
                            </a>

                            <a href="{{ asset('documents/CEFET - Ficha Individual de Frequência.xlsx') }}" download class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all flex items-center gap-3 group">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined">file_download</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-slate-100 group-hover:text-emerald-600 transition-colors">Ficha de Frequência Oficial</div>
                                    <div class="text-[11px] text-slate-500">Arquivo Excel (.xlsx) homologado</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 6                                      --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-6" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">calendar_month</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Etapa 06</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Controle e Lançamento de Presenças</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-6" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Texto Resumido --}}
                <div class="p-5 rounded-2xl bg-cyan-50/60 dark:bg-cyan-950/30 border border-cyan-100 dark:border-cyan-900/50">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-cyan-800 dark:text-cyan-300 mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Texto Resumido
                    </h3>
                    <p class="text-sm sm:text-base text-cyan-900 dark:text-cyan-200 leading-relaxed font-medium">
                        Durante o estágio, o estudante deve registrar sua frequência por meio da ficha de frequência, mantendo o controle dos dias e das horas realizadas.
                    </p>
                </div>

                {{-- Explicação Detalhada & Tabela de Códigos --}}
                <div class="space-y-6 text-slate-700 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
                    <p>
                        A <strong>Ficha de Frequência</strong> é o documento comprobatório oficial da assiduidade e pontualidade do estagiário. O correto preenchimento garante a comprovação das horas necessárias para a homologação acadêmica.
                    </p>

                    {{-- Tabela dos Códigos Padronizados --}}
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-base flex items-center gap-2">
                            <span class="material-symbols-outlined text-cyan-600">code</span>
                            Códigos Oficiais Utilizados na Ficha de Frequência:
                        </h4>

                        <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">
                            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                                <thead>
                                    <tr class="bg-slate-100 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 uppercase tracking-wider text-[11px] font-bold border-b border-slate-200 dark:border-slate-700">
                                        <th class="py-3 px-4 w-28 text-center">Código</th>
                                        <th class="py-3 px-4 w-48">Significado</th>
                                        <th class="py-3 px-4">Orientação de Preenchimento</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                    <tr>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-bold font-mono text-sm bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800">C</span>
                                        </td>
                                        <td class="py-3 px-4 font-bold text-slate-900 dark:text-slate-100">Comparecimento / Presença</td>
                                        <td class="py-3 px-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                            Utilizado para registrar os dias em que o estudante esteve presente e cumpriu suas atividades normais de acordo com a jornada pactuada.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-bold font-mono text-sm bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 border border-rose-300 dark:border-rose-800">F</span>
                                        </td>
                                        <td class="py-3 px-4 font-bold text-slate-900 dark:text-slate-100">Falta</td>
                                        <td class="py-3 px-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                            Utilizado para registrar os dias em que o estudante não compareceu às atividades previstas de estágio.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-bold font-mono text-sm bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 border border-amber-300 dark:border-amber-800">L</span>
                                        </td>
                                        <td class="py-3 px-4 font-bold text-slate-900 dark:text-slate-100">Licença</td>
                                        <td class="py-3 px-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                            Utilizado para identificar períodos de licença justificada (licença médica, luto ou legalmente autorizada mediante atestado).
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-bold font-mono text-sm bg-slate-200 text-slate-800 dark:bg-slate-800 dark:text-slate-300 border border-slate-300 dark:border-slate-700">X</span>
                                        </td>
                                        <td class="py-3 px-4 font-bold text-slate-900 dark:text-slate-100">Dias sem expediente</td>
                                        <td class="py-3 px-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                            Utilizado para feriados, recessos, sábados e domingos em que não há expediente na organização concedente, conforme a orientação da ficha.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Orientações Adicionais e Atalho para o Sistema --}}
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 space-y-3">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">Controle Digital pelo NEXO:</h4>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                            A plataforma NEXO automatiza esse preenchimento. Você pode marcar suas horas trabalhadas diretamente no calendário digital para que o supervisor homologue digitalmente e o sistema preencha a ficha oficial.
                        </p>
                        <div class="pt-1">
                            <a href="/controle-horas" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                                Ir para o Controle de Horas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- CONTEÚDO DETALHADO — ETAPA 7                                      --}}
        {{-- ================================================================= --}}
        <div id="conteudo-etapa-7" class="conteudo-etapa hidden space-y-6">
            <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">task_alt</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Etapa 07</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100">Conclusão e Relatório Final</h2>
                        </div>
                    </div>
                    <div id="detalhe-status-7" class="detalhe-badge-status self-start sm:self-auto"></div>
                </div>

                {{-- Texto Resumido --}}
                <div class="p-5 rounded-2xl bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/50">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-300 mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span> Texto Resumido
                    </h3>
                    <p class="text-sm sm:text-base text-emerald-900 dark:text-emerald-200 leading-relaxed font-medium">
                        Ao finalizar o estágio, o estudante deve organizar e apresentar a documentação comprobatória, incluindo o relatório final das atividades desenvolvidas.
                    </p>
                </div>

                {{-- Explicação Detalhada do Relatório Final --}}
                <div class="space-y-6 text-slate-700 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
                    <p>
                        O <strong>Relatório Final de Estágio</strong> tem como objetivo registrar, estruturar e analisar criticamente toda a experiência profissional adquirida durante o período de permanência na concedente.
                    </p>

                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 space-y-2">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">Conteúdo Obrigatório do Relatório:</h4>
                        <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                            <li>Descrição detalhada das atividades práticas executadas;</li>
                            <li>Conhecimentos teóricos aplicados e metodologias técnicas adotadas;</li>
                            <li>Competências e experiências profissionais adquiridas;</li>
                            <li>Relação explícita entre as atividades vivenciadas e a formação técnica curricular;</li>
                            <li>Autoavaliação dos aprendizados, desafios superados e resultados alcançados.</li>
                        </ul>
                    </div>

                    {{-- Documentação Complementar Obrigatória --}}
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-base flex items-center gap-2">
                            <span class="material-symbols-outlined text-emerald-600">folder_special</span>
                            Documentação Complementar para Homologação:
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-2">
                                <div class="font-bold text-xs sm:text-sm text-emerald-600 dark:text-emerald-400">1. Ficha de Frequência</div>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Deve comprovar a carga horária mínima total, com todas as assinaturas do orientador e do supervisor. A carta de rescisão deve ser anexada caso o estágio termine antecipadamente.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-2">
                                <div class="font-bold text-xs sm:text-sm text-blue-600 dark:text-blue-400">2. Relatório de Estágio</div>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Elaborado pelo estudante no modelo oficial e devidamente assinado e avaliado com parecer do professor orientador do CEFET/RJ.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-2">
                                <div class="font-bold text-xs sm:text-sm text-indigo-600 dark:text-indigo-400">3. Declaração / Certificado</div>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Declaração oficial emitida pela concedente em papel timbrado comprovando o período, cumprimento das atividades e carga horária total.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Observação sobre Modalidade de Prática Profissional (160h) --}}
                    <div class="p-5 rounded-2xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/60 text-blue-950 dark:text-blue-200 space-y-2">
                        <div class="flex items-center gap-2 font-bold text-sm sm:text-base text-blue-900 dark:text-blue-100">
                            <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">info</span>
                            Aproveitamento de Prática Profissional (Até 160 Horas):
                        </div>
                        <p class="text-xs sm:text-sm leading-relaxed text-blue-900/90 dark:text-blue-200/90">
                            O documento institucional informa que podem ser contabilizadas <strong>até 160 horas</strong> provenientes de monitoria técnica, projetos de ensino/extensão/pesquisa e outras atividades oficialmente reconhecidas como prática profissional, mediante apresentação dos certificados cabíveis. 
                        </p>
                        <p class="text-xs text-blue-800 dark:text-blue-300 font-medium">
                            * Trata-se de uma orientação específica de composição da prática profissional (conforme limites da matriz curricular do seu curso), e não de regra universal aplicável a qualquer estágio isoladamente.
                        </p>
                    </div>

                    {{-- Downloads Oficiais --}}
                    <div class="pt-4 space-y-3">
                        <h4 class="font-bold text-slate-900 dark:text-slate-100 text-base flex items-center gap-2">
                            <span class="material-symbols-outlined text-emerald-600">download</span>
                            Baixar Modelos Homologados:
                        </h4>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('ficha.download') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[20px]">description</span>
                                Baixar Ficha Individual de Frequência (.xlsx)
                            </a>
                            <a href="{{ asset('documents/CEFET -Relatorio de estagio modelo 5.docx') }}" download class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[20px]">article</span>
                                Baixar Modelo de Relatório de Estágio (.docx)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Barra de Navegação Inferior da Etapa --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
            <button type="button"
                    id="btn-etapa-anterior"
                    onclick="navegarEtapa(-1)"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs sm:text-sm font-semibold transition-colors">
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                Etapa Anterior
            </button>

            <button type="button"
                    onclick="toggleConclusaoEtapaAtual()"
                    class="btn-toggle-conclusao inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span class="btn-texto">Marcar como concluída</span>
            </button>

            <button type="button"
                    id="btn-etapa-proxima"
                    onclick="navegarEtapa(1)"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                Próxima Etapa
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </button>
        </div>
    </div>
</main>

{{-- ========================================================================= --}}
{{-- SCRIPTS DE INTERATIVIDADE, PERSISTÊNCIA E DADOS DA TABELA                 --}}
{{-- ========================================================================= --}}
<script>
    // Estado inicial persistido no servidor
    const estadoTutorial = {
        etapaAtual: {{ $etapaAtiva ?? 'null' }},
        concluidas: @json($concluidas ?? []),
        totalEtapas: 7,
        isAutenticado: @json($isAutenticado ?? false),
        cursoSelecionado: 'telecom'
    };

    // Dados Exatos das 23 Atividades da Tabela para os 4 Cursos (Transcrição Oficial)
    const tabelaAtividades = [
        {
            nome: "Experimentos e atividades específicas em ambientes especiais",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "—", max: "80" }
            }
        },
        {
            nome: "Disciplinas específicas de laboratórios (destinadas à prática profissional)",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "—", max: "80" }
            }
        },
        {
            nome: "Projetos de ensino, extensão e pesquisa, devidamente registrados",
            cursos: {
                telecom:    { min: "—", max: "160" },
                enfermagem: { min: "—", max: "200" },
                informatica:{ min: "—", max: "160" },
                automacao:  { min: "—", max: "180" }
            }
        },
        {
            nome: "Visitas técnicas, culturais e atividades artísticas",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "30" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "—", max: "20" }
            }
        },
        {
            nome: "Simulações replicáveis, tais como modelos diplomáticos, resultante de projetos orientados",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Estágio profissional supervisionado obrigatório",
            cursos: {
                telecom:    { min: "240", max: "400" },
                enfermagem: { min: "400", max: "600" },
                informatica:{ min: "240", max: "400" },
                automacao:  { min: "240", max: "—" }
            }
        },
        {
            nome: "Estágio profissional supervisionado não-obrigatório",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Pesquisas individuais e em equipe vinculadas a projetos institucionais ou em instituições parceiras da UFCIRJ",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "90" },
                informatica:{ min: "—", max: "160" },
                automacao:  { min: "—", max: "160" }
            }
        },
        {
            nome: "Prestação de serviços, voluntário ou não",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Trabalhos de suporte técnico a atividades acadêmicas e artísticas",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "60" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Desenvolvimento de instrumentos e/ou equipamentos",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "60" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Trabalho de conclusão de curso ou similares",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "—", max: "40" }
            }
        },
        {
            nome: "Exercício de atividades de jovem aprendiz ou trainee",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "—", max: "160" },
                automacao:  { min: "—", max: "160" }
            }
        },
        {
            nome: "Participação em evento (congresso, seminário, simpósio, workshop, palestra, conferência, feira) e similar, de natureza acadêmica ou profissional",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "30" },
                informatica:{ min: "—", max: "40" },
                automacao:  { min: "—", max: "40" }
            }
        },
        {
            nome: "Atuação como empresário, inclusive MEI",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Atuação profissional em área correlatada ao curso",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Monitorias de disciplinas técnicas",
            cursos: {
                telecom:    { min: "—", max: "160" },
                enfermagem: { min: "—", max: "60" },
                informatica:{ min: "—", max: "160" },
                automacao:  { min: "—", max: "160" }
            }
        },
        {
            nome: "Monitorias de disciplinas técnicas envolvendo atividades de laboratório",
            cursos: {
                telecom:    { min: "—", max: "160" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "—", max: "160" },
                automacao:  { min: "—", max: "160" }
            }
        },
        {
            nome: "Publicação de trabalho científico",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "60" },
                informatica:{ min: "—", max: "80" },
                automacao:  { min: "—", max: "80" }
            }
        },
        {
            nome: "Apresentação oral de trabalho científico",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "30" },
                informatica:{ min: "—", max: "20" },
                automacao:  { min: "—", max: "20" }
            }
        },
        {
            nome: "Obtenção de certificações na área do curso",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "—", max: "40" },
                automacao:  { min: "—", max: "40" }
            }
        },
        {
            nome: "Serviço voluntário de caráter sociocomunitário, devidamente comprovado",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "Prática não adotada", max: "Prática não adotada" },
                informatica:{ min: "Prática não adotada", max: "Prática não adotada" },
                automacao:  { min: "Prática não adotada", max: "Prática não adotada" }
            }
        },
        {
            nome: "Atuação técnica na organização e/ou operacionalização de eventos internos e/ou externo",
            cursos: {
                telecom:    { min: "Prática não adotada", max: "Prática não adotada" },
                enfermagem: { min: "—", max: "60" },
                informatica:{ min: "—", max: "30" },
                automacao:  { min: "—", max: "40" }
            }
        }
    ];

    // Inicialização da Página
    document.addEventListener('DOMContentLoaded', () => {
        // Se visitante, tenta recuperar dados do localStorage se houver
        if (!estadoTutorial.isAutenticado) {
            try {
                const salvoLocal = localStorage.getItem('nexo_tutorial_concluidas');
                if (salvoLocal) {
                    const parsed = JSON.parse(salvoLocal);
                    if (Array.isArray(parsed) && parsed.length > 0) {
                        estadoTutorial.concluidas = Array.from(new Set([...estadoTutorial.concluidas, ...parsed]));
                    }
                }
            } catch (e) {
                console.warn('Erro ao ler localStorage', e);
            }
        }

        renderizarTabelaAtividades('telecom');
        atualizarIndicadoresProgresso();

        // Checa se há etapa na URL ou estado inicial
        const urlParams = new URLSearchParams(window.location.search);
        const etapaUrl = parseInt(urlParams.get('etapa'), 10);
        if (etapaUrl >= 1 && etapaUrl <= 7) {
            abrirEtapa(etapaUrl, false);
        } else if (estadoTutorial.etapaAtual) {
            abrirEtapa(estadoTutorial.etapaAtual, false);
        } else {
            voltarVisaoGeral(false);
        }
    });

    // Tratamento de botão voltar/avançar do navegador
    window.addEventListener('popstate', (e) => {
        const urlParams = new URLSearchParams(window.location.search);
        const etapaUrl = parseInt(urlParams.get('etapa'), 10);
        if (etapaUrl >= 1 && etapaUrl <= 7) {
            abrirEtapa(etapaUrl, false);
        } else {
            voltarVisaoGeral(false);
        }
    });

    // Abrir uma Etapa Detalhada
    function abrirEtapa(numeroEtapa, atualizarHistorico = true) {
        if (numeroEtapa < 1 || numeroEtapa > 7) return;

        estadoTutorial.etapaAtual = numeroEtapa;

        // Alterna containers visuais
        document.getElementById('secao-visao-geral').classList.add('hidden');
        document.getElementById('secao-detalhe-etapa').classList.remove('hidden');

        // Oculta todos os conteúdos e exibe o da etapa atual
        document.querySelectorAll('.conteudo-etapa').forEach(el => el.classList.add('hidden'));
        const painelEtapa = document.getElementById(`conteudo-etapa-${numeroEtapa}`);
        if (painelEtapa) {
            painelEtapa.classList.remove('hidden');
        }

        // Atualiza botões anterior / próximo
        const btnAnt = document.getElementById('btn-etapa-anterior');
        const btnProx = document.getElementById('btn-etapa-proxima');
        if (btnAnt) {
            btnAnt.disabled = numeroEtapa === 1;
            btnAnt.classList.toggle('opacity-40', numeroEtapa === 1);
            btnAnt.classList.toggle('cursor-not-allowed', numeroEtapa === 1);
        }
        if (btnProx) {
            btnProx.disabled = numeroEtapa === 7;
            btnProx.classList.toggle('opacity-40', numeroEtapa === 7);
            btnProx.classList.toggle('cursor-not-allowed', numeroEtapa === 7);
        }

        // Atualiza pílulas de navegação rápida
        document.querySelectorAll('.nav-pill').forEach((pill, idx) => {
            const num = idx + 1;
            if (num === numeroEtapa) {
                pill.className = 'nav-pill px-3 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 bg-blue-600 text-white shadow-sm border border-blue-600';
            } else {
                const foiConcluida = estadoTutorial.concluidas.includes(num);
                pill.className = foiConcluida
                    ? 'nav-pill px-3 py-1.5 rounded-xl text-xs font-semibold transition-all shrink-0 border border-emerald-300 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300'
                    : 'nav-pill px-3 py-1.5 rounded-xl text-xs font-semibold transition-all shrink-0 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700';
            }
        });

        // Atualiza estado do botão de conclusão
        atualizarBotoesConclusao(numeroEtapa);

        // Atualiza histórico do navegador
        if (atualizarHistorico) {
            const url = new URL(window.location);
            url.searchParams.set('etapa', numeroEtapa);
            window.history.pushState({ etapa: numeroEtapa }, '', url);
        }

        // Rola suavemente até o topo da seção
        document.getElementById('secao-detalhe-etapa').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // Voltar para a Visão Geral
    function voltarVisaoGeral(atualizarHistorico = true) {
        estadoTutorial.etapaAtual = null;

        document.getElementById('secao-detalhe-etapa').classList.add('hidden');
        document.getElementById('secao-visao-geral').classList.remove('hidden');

        if (atualizarHistorico) {
            const url = new URL(window.location);
            url.searchParams.delete('etapa');
            window.history.pushState({}, '', url);
        }

        document.getElementById('tutorial-app').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // Navegar para Etapa Anterior ou Próxima
    function navegarEtapa(delta) {
        if (!estadoTutorial.etapaAtual) return;
        const nova = estadoTutorial.etapaAtual + delta;
        if (nova >= 1 && nova <= 7) {
            abrirEtapa(nova);
        }
    }

    // Alternar Conclusão da Etapa Atual
    async function toggleConclusaoEtapaAtual() {
        if (!estadoTutorial.etapaAtual) return;
        await alternarConclusaoEtapa(estadoTutorial.etapaAtual);
    }

    // Requisição para persistir a conclusão da etapa
    async function alternarConclusaoEtapa(numeroEtapa) {
        const jaConcluida = estadoTutorial.concluidas.includes(numeroEtapa);
        const novoStatus = !jaConcluida;

        // Feedback otimista imediato
        if (novoStatus) {
            if (!estadoTutorial.concluidas.includes(numeroEtapa)) {
                estadoTutorial.concluidas.push(numeroEtapa);
            }
        } else {
            estadoTutorial.concluidas = estadoTutorial.concluidas.filter(e => e !== numeroEtapa);
        }

        // Se visitante, salva em localStorage
        if (!estadoTutorial.isAutenticado) {
            try {
                localStorage.setItem('nexo_tutorial_concluidas', JSON.stringify(estadoTutorial.concluidas));
            } catch (e) {}
        }

        atualizarIndicadoresProgresso();
        if (estadoTutorial.etapaAtual === numeroEtapa) {
            atualizarBotoesConclusao(numeroEtapa);
        }

        // Envia requisição persistente ao servidor
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const resposta = await fetch(`/tutorial/etapa/${numeroEtapa}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: JSON.stringify({ concluida: novoStatus })
            });

            if (resposta.ok) {
                const dados = await resposta.json();
                if (dados.concluidas) {
                    estadoTutorial.concluidas = dados.concluidas.map(n => parseInt(n, 10));
                    atualizarIndicadoresProgresso();
                    if (estadoTutorial.etapaAtual === numeroEtapa) {
                        atualizarBotoesConclusao(numeroEtapa);
                    }
                }
            }
        } catch (erro) {
            console.error('Erro ao sincronizar conclusão com o servidor:', erro);
        }
    }

    // Atualiza botões e badges de conclusão da etapa
    function atualizarBotoesConclusao(numeroEtapa) {
        const estaConcluida = estadoTutorial.concluidas.includes(numeroEtapa);
        const botoes = document.querySelectorAll('.btn-toggle-conclusao');

        botoes.forEach(btn => {
            const spanTexto = btn.querySelector('.btn-texto');
            const icone = btn.querySelector('.material-symbols-outlined');

            if (estaConcluida) {
                btn.className = 'btn-toggle-conclusao inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-sm bg-emerald-600 hover:bg-emerald-700 text-white border border-emerald-600';
                if (spanTexto) spanTexto.textContent = 'Concluída ✓ (Clique para desmarcar)';
                if (icone) icone.textContent = 'check_circle';
            } else {
                btn.className = 'btn-toggle-conclusao inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-sm bg-blue-600 hover:bg-blue-700 text-white border border-blue-600';
                if (spanTexto) spanTexto.textContent = 'Marcar como concluída';
                if (icone) icone.textContent = 'check_circle_outline';
            }
        });

        // Atualiza badge de status no detalhe da etapa
        const badgeDetalhe = document.getElementById(`detalhe-status-${numeroEtapa}`);
        if (badgeDetalhe) {
            if (estaConcluida) {
                badgeDetalhe.innerHTML = `
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        <span class="material-symbols-outlined text-[16px]">check_circle</span> Etapa Concluída
                    </span>
                `;
            } else {
                badgeDetalhe.innerHTML = `
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                        <span class="material-symbols-outlined text-[16px]">schedule</span> Etapa Pendente
                    </span>
                `;
            }
        }
    }

    // Atualiza todos os indicadores visuais de progresso
    function atualizarIndicadoresProgresso() {
        const total = estadoTutorial.totalEtapas;
        const concluidasCount = estadoTutorial.concluidas.length;
        const porcentagem = Math.round((concluidasCount / total) * 100);

        // Barra e textos do topo
        const elTexto = document.getElementById('progresso-texto');
        const elPorcentagem = document.getElementById('progresso-porcentagem');
        const elBarra = document.getElementById('progresso-barra');

        if (elTexto) elTexto.textContent = `${concluidasCount} de ${total} etapas concluídas`;
        if (elPorcentagem) elPorcentagem.textContent = `${porcentagem}%`;
        if (elBarra) elBarra.style.width = `${porcentagem}%`;

        // Atualiza dots no stepper do hero
        for (let i = 1; i <= total; i++) {
            const dot = document.getElementById(`stepper-dot-${i}`);
            if (dot) {
                const foiConcluida = estadoTutorial.concluidas.includes(i);
                if (foiConcluida) {
                    dot.className = 'stepper-dot flex items-center justify-center w-8 h-8 rounded-xl text-xs font-bold transition-all shrink-0 bg-emerald-500 text-white border border-emerald-300 shadow-sm hover:scale-105';
                    dot.innerHTML = `<span class="material-symbols-outlined text-[18px]">check</span>`;
                } else {
                    dot.className = 'stepper-dot flex items-center justify-center w-8 h-8 rounded-xl text-xs font-bold transition-all shrink-0 border border-white/30 bg-white/10 text-white hover:bg-white/25 hover:scale-105';
                    dot.textContent = i;
                }
            }

            // Atualiza badges nos cards da visão geral
            const badgeCard = document.getElementById(`badge-status-${i}`);
            const cardEl = document.getElementById(`card-etapa-${i}`);
            if (badgeCard) {
                const foiConcluida = estadoTutorial.concluidas.includes(i);
                if (foiConcluida) {
                    badgeCard.className = 'badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60';
                    badgeCard.innerHTML = `<span class="material-symbols-outlined text-[14px]">check_circle</span> Concluída`;
                    if (cardEl) {
                        cardEl.classList.add('border-emerald-200', 'dark:border-emerald-900/40');
                    }
                } else {
                    badgeCard.className = 'badge-status inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400';
                    badgeCard.innerHTML = `<span class="material-symbols-outlined text-[14px]">schedule</span> Pendente`;
                    if (cardEl) {
                        cardEl.classList.remove('border-emerald-200', 'dark:border-emerald-900/40');
                    }
                }
            }
        }
    }

    // Alternância de Curso na Tabela da Etapa 3
    function selecionarCurso(chaveCurso) {
        estadoTutorial.cursoSelecionado = chaveCurso;
        renderizarTabelaAtividades(chaveCurso);
    }

    // Renderização da Tabela de 23 Atividades para o Curso Selecionado
    function renderizarTabelaAtividades(chaveCurso) {
        const cursosInfo = {
            telecom:    { nome: "Técnico em Telecomunicações", cor: "blue" },
            enfermagem: { nome: "Técnico em Enfermagem", cor: "emerald" },
            informatica:{ nome: "Técnico em Informática", cor: "indigo" },
            automacao:  { nome: "Técnico em Automação Industrial", cor: "amber" }
        };

        // Atualiza abas
        document.querySelectorAll('.tab-curso').forEach(aba => {
            const id = aba.id.replace('tab-curso-', '');
            if (id === chaveCurso) {
                aba.className = 'tab-curso px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold border-2 transition-all text-center flex items-center justify-center gap-2 bg-amber-500 text-white border-amber-500 shadow-sm';
            } else {
                aba.className = 'tab-curso px-4 py-3 rounded-2xl text-xs sm:text-sm font-semibold border transition-all text-center flex items-center justify-center gap-2 bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800';
            }
        });

        const corpoTabela = document.getElementById('tabela-atividades-corpo');
        if (!corpoTabela) return;

        let html = '';
        tabelaAtividades.forEach((item, index) => {
            const dadosCurso = item.cursos[chaveCurso] || { min: "—", max: "—" };
            const isNaoAdotada = dadosCurso.min === "Prática não adotada" || dadosCurso.max === "Prática não adotada";

            const renderValor = (val) => {
                if (val === "Prática não adotada") {
                    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40">Prática não adotada</span>`;
                }
                if (val === "—") {
                    return `<span class="text-slate-400 dark:text-slate-500 font-mono font-bold" title="Sem limite informado no documento original">—</span>`;
                }
                return `<span class="font-mono font-bold text-slate-900 dark:text-slate-100">${val} h</span>`;
            };

            html += `
                <tr class="${isNaoAdotada ? 'bg-slate-50/40 dark:bg-slate-900/40 opacity-80' : 'hover:bg-amber-50/30 dark:hover:bg-amber-950/20'} transition-colors">
                    <td class="py-3 px-4 text-center font-mono text-xs text-slate-400 dark:text-slate-500">${index + 1}</td>
                    <td class="py-3 px-4 font-medium text-slate-900 dark:text-slate-100">
                        ${item.nome}
                    </td>
                    <td class="py-3 px-4 text-center">
                        ${renderValor(dadosCurso.min)}
                    </td>
                    <td class="py-3 px-4 text-center">
                        ${renderValor(dadosCurso.max)}
                    </td>
                </tr>
            `;
        });

        corpoTabela.innerHTML = html;
    }
</script>
@endsection
