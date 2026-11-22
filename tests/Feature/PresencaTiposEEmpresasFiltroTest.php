<?php

namespace Tests\Feature;

use App\Models\EmpresasConveniadas;
use App\Models\Estagio;
use App\Models\JornadaEstagio;
use App\Models\Presenca;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PresencaTiposEEmpresasFiltroTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-10-04 12:00:00');

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');

        $this->createSchema();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createSchema(): void
    {
        Schema::connection('sqlite')->create('atribuicoes', function (Blueprint $table) {
            $table->increments('Atribuicao_ID');
            $table->string('Nome_atribuicao', 45);
        });

        Schema::connection('sqlite')->create('usuarios', function (Blueprint $table) {
            $table->increments('user_ID');
            $table->string('Nome', 100);
            $table->string('Email', 100)->unique();
            $table->string('Senha', 255);
            $table->string('cpf', 14)->nullable();
            $table->unsignedInteger('atribuicao_id')->nullable();
            $table->boolean('ativo')->default(true);
            $table->foreign('atribuicao_id')->references('Atribuicao_ID')->on('atribuicoes');
        });

        Schema::connection('sqlite')->create('alunos', function (Blueprint $table) {
            $table->increments('aluno_id');
            $table->unsignedInteger('user_id')->unique();
            $table->string('nome', 100)->nullable();
            $table->string('curso', 100)->nullable();
            $table->string('matricula', 20)->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('user_ID')->on('usuarios');
        });

        Schema::connection('sqlite')->create('orientadores', function (Blueprint $table) {
            $table->increments('orientador_ID');
            $table->unsignedInteger('user_ID')->unique();
            $table->string('siape', 20)->nullable();
            $table->string('area', 100)->nullable();
            $table->timestamps();
            $table->foreign('user_ID')->references('user_ID')->on('usuarios');
        });

        Schema::connection('sqlite')->create('supervisores', function (Blueprint $table) {
            $table->increments('supervisor_ID');
            $table->unsignedInteger('user_ID')->unique();
            $table->string('cargo', 100)->nullable();
            $table->string('empresa', 150)->nullable();
            $table->timestamps();
            $table->foreign('user_ID')->references('user_ID')->on('usuarios');
        });

        Schema::connection('sqlite')->create('empresas_conveniadas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('empresa');
            $table->string('cnpj', 30)->unique();
            $table->date('vig_inicial')->nullable();
            $table->date('vig_final')->nullable();
            $table->string('municipio', 120)->nullable();
            $table->char('uf', 2)->nullable();
            $table->string('cep', 9)->nullable();
            $table->string('logradouro', 255)->nullable();
            $table->string('numero', 40)->nullable();
            $table->string('complemento', 120)->nullable();
            $table->string('bairro', 120)->nullable();
            $table->string('natureza_juridica', 120)->nullable();
            $table->boolean('localizacao_verificada')->default(false);
            $table->timestamp('localizacao_verificada_em')->nullable();
            $table->timestamps();
        });

        foreach ([
            '2026_10_04_000001_create_estagios_table.php',
            '2026_10_04_000002_create_jornadas_estagio_table.php',
            '2026_10_04_000003_create_presencas_table.php',
        ] as $migrationFile) {
            $migration = require base_path('database/migrations/' . $migrationFile);
            $migration->up();
        }

        DB::table('atribuicoes')->insert([
            ['Atribuicao_ID' => 1, 'Nome_atribuicao' => 'Administrador'],
            ['Atribuicao_ID' => 2, 'Nome_atribuicao' => 'Aluno'],
            ['Atribuicao_ID' => 3, 'Nome_atribuicao' => 'Orientador'],
            ['Atribuicao_ID' => 4, 'Nome_atribuicao' => 'Supervisor'],
        ]);
    }

    private function createUser(string $tipo): int
    {
        $atribuicaoId = DB::table('atribuicoes')
            ->where('Nome_atribuicao', ucfirst($tipo))
            ->value('Atribuicao_ID');
        $email = $tipo . DB::table('usuarios')->count() . '@example.test';
        $userId = DB::table('usuarios')->insertGetId([
            'Nome' => ucfirst($tipo) . ' Teste',
            'Email' => $email,
            'Senha' => bcrypt('segredo'),
            'cpf' => '000.000.000-00',
            'atribuicao_id' => $atribuicaoId,
        ], 'user_ID');

        if ($tipo === 'aluno') {
            DB::table('alunos')->insert([
                'user_id' => $userId,
                'nome' => 'Aluno ' . $userId,
                'curso' => 'Informatica',
                'matricula' => 'MAT' . $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } elseif ($tipo === 'supervisor') {
            DB::table('supervisores')->insert([
                'user_ID' => $userId,
                'empresa' => 'Empresa Teste',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('orientadores')->insert([
                'user_ID' => $userId,
                'siape' => str_pad((string) (10000000 + $userId), 8, '0', STR_PAD_LEFT),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $userId;
    }

    private function criarCenarioEstagio(): array
    {
        $alunoId = $this->createUser('aluno');
        $orientadorId = $this->createUser('orientador');
        $supervisorId = $this->createUser('supervisor');

        $orientadorRecId = DB::table('orientadores')->where('user_ID', $orientadorId)->value('orientador_ID');
        $supervisorRecId = DB::table('supervisores')->where('user_ID', $supervisorId)->value('supervisor_ID');

        $estagio = Estagio::create([
            'aluno_id' => $alunoId,
            'orientador_id' => $orientadorRecId,
            'supervisor_id' => $supervisorRecId,
            'local' => 'Empresa Teste',
            'data_inicio' => '2026-08-01',
            'data_fim' => '2026-12-20',
            'status' => Estagio::STATUS_ATIVO,
        ]);

        JornadaEstagio::create([
            'estagio_id' => $estagio->id,
            'horas_diarias' => 6.0,
            'segunda' => 1,
            'terca' => 1,
            'quarta' => 1,
            'quinta' => 1,
            'sexta' => 1,
            'sabado' => 0,
            'domingo' => 0,
        ]);

        return [
            'alunoId' => $alunoId,
            'estagio' => $estagio,
        ];
    }

    public function test_registrar_presenca_como_comparecimento_salva_codigo_c(): void
    {
        $cenario = $this->criarCenarioEstagio();
        $estagio = $cenario['estagio'];
        $alunoId = $cenario['alunoId'];

        // 2026-10-02 foi sexta-feira
        $response = $this->withSession(['usuario_id' => $alunoId])
            ->post(route('estagios.presencas.store', $estagio), [
                'modo' => 'oficial',
                'tipo' => 'comparecimento',
                'data' => '2026-10-02',
            ]);

        $response->assertRedirect(route('estagios.show', $estagio));
        $this->assertDatabaseHas('presencas', [
            'estagio_id' => $estagio->id,
            'data' => '2026-10-02 00:00:00',
            'tipo' => 'comparecimento',
            'horas' => 6.0,
        ]);

        $presenca = Presenca::first();
        $this->assertSame('C', $presenca->codigo);
    }

    public function test_registrar_falta_salva_codigo_f_com_zero_horas(): void
    {
        $cenario = $this->criarCenarioEstagio();
        $estagio = $cenario['estagio'];
        $alunoId = $cenario['alunoId'];

        // 2026-10-01 foi quinta-feira
        $response = $this->withSession(['usuario_id' => $alunoId])
            ->post(route('estagios.presencas.store', $estagio), [
                'modo' => 'oficial',
                'tipo' => 'falta',
                'data' => '2026-10-01',
                'observacao' => 'Ausência justificada',
            ]);

        $response->assertRedirect(route('estagios.show', $estagio));
        $this->assertDatabaseHas('presencas', [
            'estagio_id' => $estagio->id,
            'data' => '2026-10-01 00:00:00',
            'tipo' => 'falta',
            'horas' => 0.0,
            'observacao' => 'Ausência justificada',
        ]);

        $presenca = Presenca::where('tipo', 'falta')->first();
        $this->assertSame('F', $presenca->codigo);
    }

    public function test_registrar_feriado_salva_codigo_x_com_zero_horas(): void
    {
        $cenario = $this->criarCenarioEstagio();
        $estagio = $cenario['estagio'];
        $alunoId = $cenario['alunoId'];

        // 2026-09-30 foi quarta-feira
        $response = $this->withSession(['usuario_id' => $alunoId])
            ->post(route('estagios.presencas.store', $estagio), [
                'modo' => 'oficial',
                'tipo' => 'feriado',
                'data' => '2026-09-30',
                'observacao' => 'Feriado Municipal',
            ]);

        $response->assertRedirect(route('estagios.show', $estagio));
        $this->assertDatabaseHas('presencas', [
            'estagio_id' => $estagio->id,
            'data' => '2026-09-30 00:00:00',
            'tipo' => 'feriado',
            'horas' => 0.0,
        ]);

        $presenca = Presenca::where('tipo', 'feriado')->first();
        $this->assertSame('X', $presenca->codigo);
    }

    public function test_solicitar_licenca_sem_motivo_falha_na_validacao(): void
    {
        $cenario = $this->criarCenarioEstagio();
        $estagio = $cenario['estagio'];
        $alunoId = $cenario['alunoId'];

        // 2026-09-29 foi terça-feira
        $response = $this->withSession(['usuario_id' => $alunoId])
            ->post(route('estagios.presencas.store', $estagio), [
                'modo' => 'oficial',
                'tipo' => 'licenca',
                'data' => '2026-09-29',
                'observacao' => '',
            ]);

        $response->assertSessionHasErrors('observacao');
        $this->assertDatabaseMissing('presencas', [
            'estagio_id' => $estagio->id,
            'data' => '2026-09-29 00:00:00',
        ]);
    }

    public function test_solicitar_licenca_com_motivo_salva_codigo_l_e_guarda_motivo(): void
    {
        $cenario = $this->criarCenarioEstagio();
        $estagio = $cenario['estagio'];
        $alunoId = $cenario['alunoId'];

        // 2026-09-29 foi terça-feira
        $response = $this->withSession(['usuario_id' => $alunoId])
            ->post(route('estagios.presencas.store', $estagio), [
                'modo' => 'oficial',
                'tipo' => 'licenca',
                'data' => '2026-09-29',
                'observacao' => 'Atestado médico de consulta odontológica',
            ]);

        $response->assertRedirect(route('estagios.show', $estagio));
        $this->assertDatabaseHas('presencas', [
            'estagio_id' => $estagio->id,
            'data' => '2026-09-29 00:00:00',
            'tipo' => 'licenca',
            'horas' => 0.0,
            'observacao' => 'Atestado médico de consulta odontológica',
        ]);

        $presenca = Presenca::where('tipo', 'licenca')->first();
        $this->assertSame('L', $presenca->codigo);
    }

    public function test_sabados_e_domingos_sao_rejeitados_ao_tentar_lancar_manualmente(): void
    {
        $cenario = $this->criarCenarioEstagio();
        $estagio = $cenario['estagio'];
        $alunoId = $cenario['alunoId'];

        // 2026-10-03 foi sábado
        $response = $this->withSession(['usuario_id' => $alunoId])
            ->post(route('estagios.presencas.store', $estagio), [
                'modo' => 'oficial',
                'tipo' => 'comparecimento',
                'data' => '2026-10-03',
            ]);

        $response->assertSessionHasErrors('data');
    }

    public function test_filtro_de_empresas_por_cidade_funciona_corretamente(): void
    {
        EmpresasConveniadas::create([
            'empresa' => 'Empresa Salvador 1',
            'cnpj' => '11.111.111/0001-11',
            'vig_inicial' => '2025-01-01',
            'vig_final' => '2027-01-01',
            'municipio' => 'SALVADOR',
            'uf' => 'BA',
            'localizacao_verificada' => true,
        ]);

        EmpresasConveniadas::create([
            'empresa' => 'Empresa Rio 1',
            'cnpj' => '22.222.222/0001-22',
            'vig_inicial' => '2025-01-01',
            'vig_final' => '2027-01-01',
            'municipio' => 'RIO DE JANEIRO',
            'uf' => 'RJ',
            'localizacao_verificada' => true,
        ]);

        // Filtrar por Salvador
        $response = $this->get(route('empresas.index', ['cidade' => 'SALVADOR']));
        $response->assertOk();
        $response->assertSee('Empresa Salvador 1');
        $response->assertDontSee('Empresa Rio 1');

        // Filtrar por Rio
        $responseRio = $this->get(route('empresas.index', ['cidade' => 'RIO DE JANEIRO']));
        $responseRio->assertOk();
        $responseRio->assertSee('Empresa Rio 1');
        $responseRio->assertDontSee('Empresa Salvador 1');

        // Sem filtro: lista as duas
        $responseGeral = $this->get(route('empresas.index'));
        $responseGeral->assertOk();
        $responseGeral->assertSee('Empresa Salvador 1');
        $responseGeral->assertSee('Empresa Rio 1');

        // Cidade inexistente: mensagem clara
        $responseVazio = $this->get(route('empresas.index', ['cidade' => 'CIDADE_INEXISTENTE']));
        $responseVazio->assertOk();
        $responseVazio->assertSee('Nenhuma empresa encontrada');
        $responseVazio->assertSee('CIDADE_INEXISTENTE');
    }
}
