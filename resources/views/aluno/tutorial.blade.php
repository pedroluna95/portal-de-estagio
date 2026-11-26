@extends('layouts.app')

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10" id="tutorial-app">
    {{-- Hero com Gradiente --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 text-white p-6 sm:p-10 shadow-xl shadow-blue-500/10">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold text-blue-100 mb-4">
                <span class="material-symbols-outlined text-[16px]">school</span>
                Guia Oficial Completo — Portal de Estágio NEXO
            </div>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight mb-3">Trilha Completa do Estágio</h1>
            <p class="text-blue-100 text-base sm:text-lg leading-relaxed">
                7 etapas para você completar e formalizar, cumprir e concluir seu estágio com tranquilidade e conformidade.
            </p>

            {{-- Links Rápidos de Navegação Interna --}}
            <div class="mt-6 pt-5 border-t border-white/20">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-200 block mb-2">Acesso Rápido às Etapas:</span>
                <div class="flex flex-wrap gap-2">
                    <a href="#etapa-1" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-blue-500 text-[10px] font-bold flex items-center justify-center">1</span> Conceito
                    </a>
                    <a href="#etapa-2" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-purple-500 text-[10px] font-bold flex items-center justify-center">2</span> Tipos
                    </a>
                    <a href="#etapa-3" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-amber-500 text-[10px] font-bold flex items-center justify-center">3</span> Carga Horária
                    </a>
                    <a href="#etapa-4" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-emerald-500 text-[10px] font-bold flex items-center justify-center">4</span> Convênios
                    </a>
                    <a href="#etapa-5" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-indigo-500 text-[10px] font-bold flex items-center justify-center">5</span> Documentação
                    </a>
                    <a href="#etapa-6" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-cyan-500 text-[10px] font-bold flex items-center justify-center">6</span> Frequência
                    </a>
                    <a href="#etapa-7" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 border border-white/20 text-xs font-semibold text-white transition-all flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full bg-emerald-600 text-[10px] font-bold flex items-center justify-center">7</span> Conclusão
                    </a>
                </div>
            </div>
        </div>
        {{-- Detalhe visual de fundo --}}
        <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    {{-- ========================================================================= --}}
    {{-- TRILHA CONTÍNUA: AS 7 ETAPAS APRESENTADAS SEQUENCIALMENTE                --}}
    {{-- ========================================================================= --}}
    <div class="space-y-12">
        <div id="etapa-1" class="conteudo-etapa space-y-6 pt-2">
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
        <div id="etapa-2" class="conteudo-etapa space-y-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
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
        <div id="etapa-3" class="conteudo-etapa space-y-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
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
        <div id="etapa-4" class="conteudo-etapa space-y-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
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
                                <div class="pt-1 flex flex-wrap items-center gap-2">
                                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm text-xs sm:text-sm">
                                        <span class="material-symbols-outlined text-[18px] text-emerald-600 dark:text-emerald-400">mail</span>
                                        <span id="email-diemp-texto" class="font-mono font-semibold text-slate-800 dark:text-slate-200 select-all">convenio.diemp@grupo.cefet-rj.br</span>
                                    </div>
                                    <button type="button"
                                            onclick="copiarEmailDiemp(this)"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
                                            title="Copiar endereço de e-mail">
                                        <span class="material-symbols-outlined text-[16px]">content_copy</span>
                                        <span class="btn-copiar-texto">Copiar E-mail</span>
                                    </button>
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
        <div id="etapa-5" class="conteudo-etapa space-y-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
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
        <div id="etapa-6" class="conteudo-etapa space-y-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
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
        <div id="etapa-7" class="conteudo-etapa space-y-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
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
</main>

<script>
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



    let cursoAtivo = 'telecom';

    document.addEventListener('DOMContentLoaded', () => {
        renderizarTabelaAtividades('telecom');
    });

    function selecionarCurso(chaveCurso) {
        cursoAtivo = chaveCurso;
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

    function copiarEmailDiemp(botao) {
        const email = 'convenio.diemp@grupo.cefet-rj.br';
        const textoOriginal = botao.querySelector('.btn-copiar-texto');
        const icone = botao.querySelector('.material-symbols-outlined');

        const callbackSucesso = () => {
            if (textoOriginal) textoOriginal.textContent = 'Copiado!';
            if (icone) icone.textContent = 'check';
            botao.classList.add('bg-emerald-100', 'dark:bg-emerald-950/60', 'text-emerald-700', 'dark:text-emerald-300', 'border-emerald-300');

            setTimeout(() => {
                if (textoOriginal) textoOriginal.textContent = 'Copiar E-mail';
                if (icone) icone.textContent = 'content_copy';
                botao.classList.remove('bg-emerald-100', 'dark:bg-emerald-950/60', 'text-emerald-700', 'dark:text-emerald-300', 'border-emerald-300');
            }, 2000);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(email).then(callbackSucesso).catch(() => {
                fallbackCopiarTexto(email, callbackSucesso);
            });
        } else {
            fallbackCopiarTexto(email, callbackSucesso);
        }
    }

    function fallbackCopiarTexto(texto, callback) {
        const textarea = document.createElement('textarea');
        textarea.value = texto;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        try {
            document.execCommand('copy');
            if (callback) callback();
        } catch (e) {
            console.error('Não foi possível copiar o texto automaticamente', e);
        }
        document.body.removeChild(textarea);
    }

</script>
@endsection