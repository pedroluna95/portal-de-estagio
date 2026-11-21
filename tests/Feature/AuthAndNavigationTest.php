<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Estagio;
use App\Models\Orientador;
use App\Models\Supervisor;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuthAndNavigationTest extends TestCase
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
        $migrations = [
            '2026_08_15_000001_create_atribuicoes_table.php',
            '2026_08_15_000002_create_empresas_conveniadas_table.php',
            '2026_08_15_000003_create_usuarios_table.php',
            '2026_09_28_000001_create_alunos_table.php',
            '2026_09_28_000002_create_orientadores_table.php',
            '2026_09_28_000003_create_supervisores_table.php',
            '2026_10_04_000001_create_estagios_table.php',
            '2026_10_04_000002_create_jornadas_estagio_table.php',
            '2026_10_04_000003_create_presencas_table.php',
        ];

        foreach ($migrations as $file) {
            $migration = require base_path('database/migrations/' . $file);
            $migration->up();
        }
    }

    public function test_guest_can_access_public_pages(): void
    {
        $this->get('/')->assertRedirect('/home');
        $this->get('/home')->assertOk()->assertSee('NEXO');
        $this->get('/login')->assertOk()->assertSee('Entrar');
        $this->get('/cadastro')->assertOk()->assertSee('Cadastro');
        $this->get('/empresas')->assertOk()->assertSee('Empresas Conveniadas');
        $this->get('/tutorial')->assertOk()->assertSee('Trilha Completa do Estágio');
        $this->get('/ficha-frequencia')->assertOk();
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = Usuario::create([
            'Nome' => 'Aluno Teste',
            'Email' => 'aluno@ufci.br',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 2,
        ]);
        Aluno::create([
            'user_id' => $user->user_ID,
            'nome' => 'Aluno Teste',
            'matricula' => '2026001',
            'curso' => 'Informatica',
            'periodo' => 5,
        ]);

        // Login com credenciais válidas
        $resLogin = $this->post('/login', [
            'email' => 'aluno@ufci.br',
            'senha' => 'senha123',
        ]);
        $resLogin->assertRedirect('/dashboard');
        $this->assertEquals($user->user_ID, session('usuario_id'));

        // Acesso ao dashboard autenticado
        $resDash = $this->get('/dashboard');
        $resDash->assertOk()->assertSee('Área do Aluno');

        // Logout
        $resLogout = $this->post('/logout');
        $resLogout->assertRedirect('/login');
        $this->assertNull(session('usuario_id'));
    }

    public function test_cadastro_aluno_validations(): void
    {
        $res = $this->post('/cadastro', [
            'tipo' => 'aluno',
            'nome' => 'Novo Aluno',
            'email' => 'novo.aluno@ufci.br',
            'cpf' => '111.444.777-35',
            'senha' => 'senha123',
            'confirmar_senha' => 'senha123',
            'matricula' => '2026999',
            'curso' => 'Informatica',
        ]);

        $res->assertRedirect('/login');
        $this->assertDatabaseHas('usuarios', ['Email' => 'novo.aluno@ufci.br']);
        $this->assertDatabaseHas('alunos', ['matricula' => '2026999']);
    }

    public function test_aluno_profile_update(): void
    {
        $user = Usuario::create([
            'Nome' => 'Aluno Perfil',
            'Email' => 'aluno.perfil@ufci.br',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 2,
        ]);
        $aluno = Aluno::create([
            'user_id' => $user->user_ID,
            'nome' => 'Aluno Perfil',
            'matricula' => '2026555',
            'curso' => 'Informatica',
            'periodo' => 3,
        ]);

        $response = $this->withSession(['usuario_id' => $user->user_ID])
            ->get('/perfil');
        $response->assertOk()->assertSee('Meu Perfil');
    }
}
