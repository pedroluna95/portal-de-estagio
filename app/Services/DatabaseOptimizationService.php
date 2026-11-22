<?php

namespace App\Services;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DatabaseOptimizationService
{
    public function verificarEOtimizar(): array
    {
        $relatorio = [
            'colunas_adicionadas' => [],
            'indices_adicionados' => [],
            'tabelas_analisadas' => [],
            'tabelas_otimizadas' => [],
            'erros' => [],
            'status' => 'sucesso',
            'timestamp' => now()->toDateTimeString(),
        ];

        // 1. Verificação e alinhamento de colunas em todas as tabelas
        $this->alinharColunas($relatorio);

        // 2. Criação de índices estratégicos para performance
        $this->otimizarIndices($relatorio);

        // 3. Manutenção física (ANALYZE e OPTIMIZE) nas tabelas
        $this->executarManutencaoTabelas($relatorio);

        // Grava no log do Laravel
        Log::info('Verificação e otimização do banco de dados executada.', $relatorio);

        // Salva relatório em JSON na pasta storage para auditoria
        @file_put_contents(
            storage_path('app/database_optimization_last_run.json'),
            json_encode($relatorio, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return $relatorio;
    }

    protected function alinharColunas(array &$relatorio): void
    {
        // Tabela: presencas
        if (Schema::hasTable('presencas')) {
            Schema::table('presencas', function (Blueprint $table) use (&$relatorio) {
                if (! Schema::hasColumn('presencas', 'tipo')) {
                    $table->string('tipo', 20)->default('comparecimento')->after('modo');
                    $relatorio['colunas_adicionadas'][] = 'presencas.tipo';
                }
                if (! Schema::hasColumn('presencas', 'parecer_orientador')) {
                    $table->string('parecer_orientador', 500)->nullable()->after('observacao');
                    $relatorio['colunas_adicionadas'][] = 'presencas.parecer_orientador';
                }
                if (! Schema::hasColumn('presencas', 'parecer_supervisor')) {
                    $table->string('parecer_supervisor', 500)->nullable()->after('parecer_orientador');
                    $relatorio['colunas_adicionadas'][] = 'presencas.parecer_supervisor';
                }
            });
        }

        // Tabela: estagios
        if (Schema::hasTable('estagios')) {
            Schema::table('estagios', function (Blueprint $table) use (&$relatorio) {
                if (! Schema::hasColumn('estagios', 'ficha_assinada_path')) {
                    $table->string('ficha_assinada_path', 255)->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.ficha_assinada_path';
                }
                if (! Schema::hasColumn('estagios', 'ficha_assinada_em')) {
                    $table->timestamp('ficha_assinada_em')->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.ficha_assinada_em';
                }
                if (! Schema::hasColumn('estagios', 'relatorio_estagio_path')) {
                    $table->string('relatorio_estagio_path', 255)->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.relatorio_estagio_path';
                }
                if (! Schema::hasColumn('estagios', 'relatorio_estagio_em')) {
                    $table->timestamp('relatorio_estagio_em')->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.relatorio_estagio_em';
                }
                if (! Schema::hasColumn('estagios', 'avaliacao_supervisor')) {
                    $table->json('avaliacao_supervisor')->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.avaliacao_supervisor';
                }
                if (! Schema::hasColumn('estagios', 'avaliacao_supervisor_em')) {
                    $table->timestamp('avaliacao_supervisor_em')->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.avaliacao_supervisor_em';
                }
                if (! Schema::hasColumn('estagios', 'avaliacao_orientador_nota')) {
                    $table->string('avaliacao_orientador_nota', 5)->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.avaliacao_orientador_nota';
                }
                if (! Schema::hasColumn('estagios', 'avaliacao_orientador_parecer')) {
                    $table->text('avaliacao_orientador_parecer')->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.avaliacao_orientador_parecer';
                }
                if (! Schema::hasColumn('estagios', 'avaliacao_orientador_em')) {
                    $table->timestamp('avaliacao_orientador_em')->nullable();
                    $relatorio['colunas_adicionadas'][] = 'estagios.avaliacao_orientador_em';
                }
            });
        }

        // Tabela: empresas_conveniadas
        if (Schema::hasTable('empresas_conveniadas')) {
            Schema::table('empresas_conveniadas', function (Blueprint $table) use (&$relatorio) {
                if (! Schema::hasColumn('empresas_conveniadas', 'municipio')) {
                    $table->string('municipio', 120)->nullable();
                    $relatorio['colunas_adicionadas'][] = 'empresas_conveniadas.municipio';
                }
                if (! Schema::hasColumn('empresas_conveniadas', 'uf')) {
                    $table->char('uf', 2)->nullable();
                    $relatorio['colunas_adicionadas'][] = 'empresas_conveniadas.uf';
                }
                if (! Schema::hasColumn('empresas_conveniadas', 'localizacao_verificada')) {
                    $table->boolean('localizacao_verificada')->default(false);
                    $relatorio['colunas_adicionadas'][] = 'empresas_conveniadas.localizacao_verificada';
                }
            });
        }
    }

    protected function otimizarIndices(array &$relatorio): void
    {
        $indicesParaVerificar = [
            'presencas' => [
                'idx_presencas_estagio_data' => ['estagio_id', 'data'],
                'idx_presencas_status_modo' => ['status', 'modo'],
                'idx_presencas_data' => ['data'],
            ],
            'estagios' => [
                'idx_estagios_status_datafim' => ['status', 'data_fim'],
                'idx_estagios_aluno_status' => ['aluno_id', 'status'],
                'idx_estagios_supervisor_status' => ['supervisor_id', 'status'],
                'idx_estagios_orientador_status' => ['orientador_id', 'status'],
            ],
            'usuarios' => [
                'idx_usuarios_atribuicao_ativo' => ['atribuicao_id', 'ativo'],
                'idx_usuarios_email' => ['Email'],
            ],
            'empresas_conveniadas' => [
                'idx_empresas_vigencia' => ['vig_inicial', 'vig_final'],
                'idx_empresas_uf_municipio' => ['uf', 'municipio'],
            ],
        ];

        foreach ($indicesParaVerificar as $tabela => $indices) {
            if (! Schema::hasTable($tabela)) {
                continue;
            }

            foreach ($indices as $nomeIndice => $colunas) {
                try {
                    $existe = $this->indiceExiste($tabela, $nomeIndice);
                    if (! $existe) {
                        Schema::table($tabela, function (Blueprint $table) use ($colunas, $nomeIndice) {
                            $table->index($colunas, $nomeIndice);
                        });
                        $relatorio['indices_adicionados'][] = "{$tabela}.{$nomeIndice}";
                    }
                } catch (\Throwable $e) {
                    // Silencia se o índice já existir ou nome conflitante
                }
            }
        }
    }

    protected function executarManutencaoTabelas(array &$relatorio): void
    {
        $tabelas = [
            'atribuicoes',
            'usuarios',
            'alunos',
            'orientadores',
            'supervisores',
            'estagios',
            'jornadas_estagio',
            'presencas',
            'empresas_conveniadas',
            'tutorial_progresso',
        ];

        foreach ($tabelas as $tabela) {
            if (! Schema::hasTable($tabela)) {
                continue;
            }

            try {
                DB::statement("ANALYZE TABLE `{$tabela}`");
                $relatorio['tabelas_analisadas'][] = $tabela;
            } catch (\Throwable $e) {
                $relatorio['erros'][] = "ANALYZE {$tabela}: " . $e->getMessage();
            }

            try {
                DB::statement("OPTIMIZE TABLE `{$tabela}`");
                $relatorio['tabelas_otimizadas'][] = $tabela;
            } catch (\Throwable $e) {
                $relatorio['erros'][] = "OPTIMIZE {$tabela}: " . $e->getMessage();
            }
        }
    }

    protected function indiceExiste(string $tabela, string $nomeIndice): bool
    {
        try {
            $indices = DB::select("SHOW INDEX FROM `{$tabela}` WHERE Key_name = ?", [$nomeIndice]);
            return ! empty($indices);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
