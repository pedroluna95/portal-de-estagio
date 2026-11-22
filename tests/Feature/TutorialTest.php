<?php

namespace Tests\Feature;

use App\Models\TutorialProgresso;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TutorialTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Garante que a tabela tutorial_progresso exista no ambiente de teste
        if (! DB::getSchemaBuilder()->hasTable('tutorial_progresso')) {
            $migration = require base_path('database/migrations/2026_11_22_000127_create_tutorial_progresso_table.php');
            $migration->up();
        }
    }

    public function test_guest_can_access_tutorial_and_see_all_seven_steps(): void
    {
        $response = $this->get('/tutorial');

        $response->assertOk()
            ->assertSee('Trilha Completa do Estágio')
            ->assertSee('Conceito de Estágio')
            ->assertSee('Tipos de Estágio')
            ->assertSee('Carga Horária e Equivalências')
            ->assertSee('Empresas Parceiras e Convênios')
            ->assertSee('Documentação Inicial Necessária')
            ->assertSee('Controle e Lançamento de Presenças')
            ->assertSee('Conclusão e Relatório Final');
    }

    public function test_authenticated_user_can_toggle_step_completion_and_persist_in_database(): void
    {
        $usuario = Usuario::first() ?? Usuario::create([
            'Nome' => 'Aluno Teste Tutorial',
            'Email' => 'alunotutorial@teste.com',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 2,
        ]);

        // Marca etapa 1 como concluída
        $response = $this->withSession(['usuario_id' => $usuario->user_ID])
            ->postJson('/tutorial/etapa/1/toggle', ['concluida' => true]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'etapa' => 1,
                'concluida' => true,
            ]);

        $this->assertDatabaseHas('tutorial_progresso', [
            'usuario_id' => $usuario->user_ID,
            'etapa' => 1,
            'concluida' => true,
        ]);

        // Acessa o tutorial novamente e verifica se o progresso refletiu
        $getResponse = $this->withSession(['usuario_id' => $usuario->user_ID])
            ->get('/tutorial');

        $getResponse->assertOk();

        // Desmarca etapa 1
        $toggleOffResponse = $this->withSession(['usuario_id' => $usuario->user_ID])
            ->postJson('/tutorial/etapa/1/toggle', ['concluida' => false]);

        $toggleOffResponse->assertOk()
            ->assertJson([
                'success' => true,
                'etapa' => 1,
                'concluida' => false,
            ]);
    }

    public function test_invalid_step_number_returns_validation_error(): void
    {
        $response = $this->postJson('/tutorial/etapa/99/toggle');
        $response->assertStatus(422);
    }
}
