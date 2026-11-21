<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Estagio;
use App\Models\JornadaEstagio;
use App\Models\Orientador;
use App\Models\Presenca;
use App\Models\Supervisor;
use App\Models\Usuario;
use App\Services\FichaFrequenciaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FichaFrequenciaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');

        $this->createSchema();
    }

    private function createSchema(): void
    {
        $files = [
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

        foreach ($files as $file) {
            $migration = require base_path('database/migrations/' . $file);
            $migration->up();
        }
    }

    private function criarCenarioEstagio(
        string $dataInicio = '2026-10-27',
        string $dataFim = '2026-11-27',
        float $horasDiarias = 4.0
    ): array {
        // Aluno
        $userAluno = Usuario::create([
            'Nome' => 'Carlos Silva Aluno',
            'Email' => 'carlos@estagio.cefet.br',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 2,
        ]);
        $aluno = Aluno::create([
            'user_id' => $userAluno->user_ID,
            'nome' => $userAluno->Nome,
            'matricula' => '20261001INF',
            'curso' => 'Engenharia de Computação',
        ]);

        // Orientador
        $userOrientador = Usuario::create([
            'Nome' => 'Prof. Roberto Orientador',
            'Email' => 'roberto@cefet.br',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 3,
        ]);
        $orientador = Orientador::create([
            'user_ID' => $userOrientador->user_ID,
            'siape' => '98765432',
            'area' => 'Sistemas de Informação',
        ]);

        // Supervisor
        $userSupervisor = Usuario::create([
            'Nome' => 'Dra. Marina Supervisora',
            'Email' => 'marina@techcorp.com',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 4,
        ]);
        $supervisor = Supervisor::create([
            'user_ID' => $userSupervisor->user_ID,
            'cargo' => 'Gerente de Engenharia',
            'empresa' => 'TechCorp Soluções',
        ]);

        // Estágio
        $estagio = Estagio::create([
            'aluno_id' => $aluno->user_id,
            'orientador_id' => $orientador->orientador_ID,
            'supervisor_id' => $supervisor->supervisor_ID,
            'local' => 'TechCorp Soluções',
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
            'status' => Estagio::STATUS_ATIVO,
        ]);

        // Jornada
        $jornada = JornadaEstagio::create([
            'estagio_id' => $estagio->id,
            'horas_diarias' => $horasDiarias,
            'segunda' => true,
            'terca' => true,
            'quarta' => true,
            'quinta' => true,
            'sexta' => true,
            'sabado' => false,
            'domingo' => false,
        ]);

        return compact('userAluno', 'aluno', 'userOrientador', 'orientador', 'userSupervisor', 'supervisor', 'estagio', 'jornada');
    }

    public function test_template_original_existe_e_pode_ser_carregado(): void
    {
        $service = new FichaFrequenciaService();
        $path = $service->getTemplatePath();

        $this->assertFileExists($path);
    }

    public function test_preenchimento_automatico_dos_dados_cadastrais(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $service = new FichaFrequenciaService();
        $spreadsheet = $service->preencherFicha($estagio);
        $sheet = $spreadsheet->getActiveSheet();

        // Dados do Aluno e Curso
        $this->assertEquals('Carlos Silva Aluno', $sheet->getCell('F3')->getValue());
        $this->assertEquals('Curso de: Engenharia de Computação', $sheet->getCell('Z3')->getValue());
        $this->assertEquals('20261001INF', $sheet->getCell('F4')->getValue());
        $this->assertEquals('Unidade: Maracanã', $sheet->getCell('Z4')->getValue());

        // Dados da Empresa, Vigência e Carga Horária
        $this->assertEquals('TechCorp Soluções', $sheet->getCell('F5')->getValue());
        $this->assertEquals('27/10/2026 a 27/11/2026', $sheet->getCell('AC5')->getValue());
        $this->assertEquals('4 h', $sheet->getCell('AQ5')->getValue());

        // Supervisor
        $this->assertEquals('Dra. Marina Supervisora', $sheet->getCell('C32')->getValue());
        $this->assertEquals('Gerente de Engenharia', $sheet->getCell('Q32')->getValue());

        // Professor Orientador e SIAPE
        $this->assertEquals('Nome: Prof. Roberto Orientador', $sheet->getCell('AH42')->getValue());
        $this->assertEquals('Siape:   98765432', $sheet->getCell('AH44')->getValue());
    }

    public function test_preenchimento_calendario_respeitando_legendas(): void
    {
        $dados = $this->criarCenarioEstagio('2026-10-27', '2026-11-27', 4.0);
        $estagio = $dados['estagio'];

        // Registrar presenças aprovadas nos dias 27, 29 e 30 de Outubro
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-10-27',
            'horas' => 4.0,
            'modo' => 'oficial',
            'status' => 'aprovada',
        ]);
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-10-29',
            'horas' => 4.0,
            'modo' => 'oficial',
            'status' => 'aprovada',
        ]);
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-10-30',
            'horas' => 4.0,
            'modo' => 'oficial',
            'status' => 'aprovada',
        ]);

        // Registrar presença aprovada nos dias 03 e 04 de Novembro
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-11-03',
            'horas' => 4.0,
            'modo' => 'oficial',
            'status' => 'aprovada',
        ]);
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-11-04',
            'horas' => 4.0,
            'modo' => 'oficial',
            'status' => 'aprovada',
        ]);

        // Registrar uma falta oficial (recusada) no dia 05/11/2026
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-11-05',
            'horas' => 4.0,
            'modo' => 'oficial',
            'status' => 'recusada',
        ]);

        $service = new FichaFrequenciaService();
        $spreadsheet = $service->preencherFicha($estagio);
        $sheet = $spreadsheet->getActiveSheet();

        // Linha 17 = Outubro
        // Dias 1 a 26 estão fora da vigência -> devem ser vazios/nulos
        $this->assertNull($sheet->getCell('E17')->getValue()); // Dia 1
        $this->assertNull($sheet->getCell('AI17')->getValue()); // Dia 26

        // Dia 27 (Terça-feira): vigência ativa com ponto aprovado -> 'C' (Compareceu)
        $this->assertEquals('C', $sheet->getCell('AJ17')->getValue());

        // Dia 28 (Quarta-feira): Dia do Servidor Público (Feriado escolar) -> 'X'
        $this->assertEquals('X', $sheet->getCell('AK17')->getValue());

        // Dia 29 (Quinta-feira): dia útil com ponto aprovado -> 'C'
        $this->assertEquals('C', $sheet->getCell('AL17')->getValue());

        // Dia 30 (Sexta-feira): dia útil com ponto aprovado -> 'C'
        $this->assertEquals('C', $sheet->getCell('AM17')->getValue());

        // Dia 31 (Sábado): Fim de semana -> 'X'
        $this->assertEquals('X', $sheet->getCell('AN17')->getValue());

        // Linha 18 = Novembro
        // Dia 1 (Domingo): Fim de semana -> 'X'
        $this->assertEquals('X', $sheet->getCell('E18')->getValue());

        // Dia 2 (Segunda-feira): Finados (Feriado Nacional) -> 'X'
        $this->assertEquals('X', $sheet->getCell('H18')->getValue());

        // Dia 3 e 4 (Terça e Quarta): dias úteis com ponto aprovado -> 'C'
        $this->assertEquals('C', $sheet->getCell('I18')->getValue());
        $this->assertEquals('C', $sheet->getCell('J18')->getValue());

        // Dia 5 (Quinta-feira): falta registrada (recusada) -> 'F'
        $this->assertEquals('F', $sheet->getCell('L18')->getValue());

        // Dia 6 (Sexta-feira): anterior a hoje (21/11/2026) sem ponto registrado -> 'F' (Falta)
        $this->assertEquals('F', $sheet->getCell('M18')->getValue());

        // Dia 15 (Domingo): Proclamação da República -> 'X'
        $this->assertEquals('X', $sheet->getCell('W18')->getValue());

        // Dia 20 (Sexta-feira): Consciência Negra (Feriado Nacional/RJ) -> 'X'
        $this->assertEquals('X', $sheet->getCell('AC18')->getValue());

        // Dia 23 a 27/11 (Segunda a Sexta): dias úteis que ainda faltam na vigência (futuros em relação a 21/11/2026) -> vazios/nulos
        $this->assertNull($sheet->getCell('AF18')->getValue()); // Dia 23 (Segunda)
        $this->assertNull($sheet->getCell('AG18')->getValue()); // Dia 24 (Terça)
        $this->assertNull($sheet->getCell('AJ18')->getValue()); // Dia 27 (Sexta)

        // Dias após 27/11 (ex: dia 28, 29, 30) -> fora da vigência -> vazios/nulos
        $this->assertNull($sheet->getCell('AK18')->getValue()); // Dia 28
        $this->assertNull($sheet->getCell('AL18')->getValue()); // Dia 29
        $this->assertNull($sheet->getCell('AM18')->getValue()); // Dia 30
    }

    public function test_calculo_das_formulas_de_horas_e_totais(): void
    {
        $dados = $this->criarCenarioEstagio('2026-10-27', '2026-11-27', 4.0);
        $estagio = $dados['estagio'];

        // Registrar 3 presenças aprovadas em Outubro (dias 27, 29, 30)
        foreach (['2026-10-27', '2026-10-29', '2026-10-30'] as $data) {
            Presenca::create([
                'estagio_id' => $estagio->id,
                'data' => $data,
                'horas' => 4.0,
                'modo' => 'oficial',
                'status' => 'aprovada',
            ]);
        }

        // Registrar 2 presenças aprovadas em Novembro (dias 03, 04)
        foreach (['2026-11-03', '2026-11-04'] as $data) {
            Presenca::create([
                'estagio_id' => $estagio->id,
                'data' => $data,
                'horas' => 4.0,
                'modo' => 'oficial',
                'status' => 'aprovada',
            ]);
        }

        $service = new FichaFrequenciaService();
        $spreadsheet = $service->preencherFicha($estagio);
        $sheet = $spreadsheet->getActiveSheet();

        // Em Outubro (linha 17): 3 presenças aprovadas
        $this->assertEquals(3, $sheet->getCell('AO17')->getCalculatedValue());
        $this->assertEquals(12, $sheet->getCell('AQ17')->getCalculatedValue()); // 3 * 4h = 12h

        // Em Novembro (linha 18): 2 presenças aprovadas
        $this->assertEquals(2, $sheet->getCell('AO18')->getCalculatedValue());
        $this->assertEquals(8, $sheet->getCell('AQ18')->getCalculatedValue()); // 2 * 4h = 8h

        // Totais na linha 20
        $this->assertEquals(5, $sheet->getCell('AO20')->getCalculatedValue()); // 3 + 2 = 5 presenças
        $this->assertEquals(20, $sheet->getCell('AQ20')->getCalculatedValue()); // 12 + 8 = 20 horas
    }

    public function test_diferentes_periodos_de_vigencia_semestre_letivo(): void
    {
        // Período de 01/03/2026 a 30/06/2026 (4 meses com 6h diárias)
        $dados = $this->criarCenarioEstagio('2026-03-01', '2026-06-30', 6.0);
        $estagio = $dados['estagio'];

        // Registrar 1 presença aprovada em Março
        Presenca::create([
            'estagio_id' => $estagio->id,
            'data' => '2026-03-02',
            'horas' => 6.0,
            'modo' => 'oficial',
            'status' => 'aprovada',
        ]);

        $service = new FichaFrequenciaService();
        $spreadsheet = $service->preencherFicha($estagio);
        $sheet = $spreadsheet->getActiveSheet();

        $this->assertEquals('6 h', $sheet->getCell('AQ5')->getValue());

        // Março (linha 10): Ano 2026 e AP10 = 6
        $this->assertEquals(2026, $sheet->getCell('D10')->getValue());
        $this->assertEquals(6, $sheet->getCell('AP10')->getValue());

        // Abril (linha 11): Ano 2026 e AP11 = 6
        $this->assertEquals(2026, $sheet->getCell('D11')->getValue());
        $this->assertEquals(6, $sheet->getCell('AP11')->getValue());

        // Maio (linha 12): Ano 2026 e AP12 = 6
        $this->assertEquals(2026, $sheet->getCell('D12')->getValue());
        $this->assertEquals(6, $sheet->getCell('AP12')->getValue());

        // Junho (linha 13): Ano 2026 e AP13 = 6
        $this->assertEquals(2026, $sheet->getCell('D13')->getValue());
        $this->assertEquals(6, $sheet->getCell('AP13')->getValue());

        // Meses fora da vigência (Janeiro, Fevereiro, Julho a Dezembro) devem ter D nulo
        $this->assertNull($sheet->getCell('D8')->getValue()); // Janeiro
        $this->assertNull($sheet->getCell('D9')->getValue()); // Fevereiro
        $this->assertNull($sheet->getCell('D14')->getValue()); // Julho
        $this->assertNull($sheet->getCell('D19')->getValue()); // Dezembro

        // Verificar cálculo do total com a presença registrada
        $totalPresencas = $sheet->getCell('AO20')->getCalculatedValue();
        $totalHoras = $sheet->getCell('AQ20')->getCalculatedValue();

        $this->assertEquals(1, $totalPresencas);
        $this->assertEquals(6, $totalHoras);
    }

    public function test_download_requer_autenticacao(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $response = $this->get(route('estagios.ficha', $estagio));
        $response->assertRedirect('/login');
    }

    public function test_aluno_nao_pode_baixar_ficha(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $response = $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->get(route('estagios.ficha', $estagio));

        $response->assertForbidden();
    }

    public function test_orientador_nao_pode_baixar_ficha(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $resOrientador = $this->withSession(['usuario_id' => $dados['userOrientador']->user_ID])
            ->get(route('estagios.ficha', $estagio));

        $resOrientador->assertForbidden();
    }

    public function test_somente_supervisor_pode_baixar_ficha(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $resSupervisor = $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->get(route('estagios.ficha', $estagio));
        $resSupervisor->assertOk();
        $resSupervisor->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_supervisor_de_outro_estagio_nao_pode_baixar_ficha(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $outroUser = Usuario::create([
            'Nome' => 'Outro Supervisor',
            'Email' => 'outro.sup@techcorp.com',
            'Senha' => bcrypt('senha123'),
            'atribuicao_id' => 4,
        ]);
        Supervisor::create([
            'user_ID' => $outroUser->user_ID,
            'cargo' => 'Coordenador',
            'empresa' => 'Outra Empresa',
        ]);

        $response = $this->withSession(['usuario_id' => $outroUser->user_ID])
            ->get(route('estagios.ficha', $estagio));

        $response->assertNotFound();
    }

    public function test_rota_publica_ficha_frequencia(): void
    {
        // Rota pública para modelo em branco do documento
        $response = $this->get(route('ficha.download'));
        $response->assertOk();

        // Mesmo autenticado, baixa sempre o modelo em branco
        $dados = $this->criarCenarioEstagio();
        $responseAuth = $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->get(route('ficha.download'));
        $responseAuth->assertOk();
    }

    public function test_supervisor_faz_upload_ficha_assinada_e_orientador_recebe(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $arquivoFicha = \Illuminate\Http\UploadedFile::fake()->create('ficha_assinada.pdf', 500, 'application/pdf');

        // Aluno tenta fazer upload da ficha assinada -> Bloqueado (403)
        $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->post(route('estagios.upload.ficha', $estagio), [
                'ficha_assinada' => $arquivoFicha,
            ])->assertForbidden();

        // Supervisor faz upload da ficha assinada com sucesso
        $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->post(route('estagios.upload.ficha', $estagio), [
                'ficha_assinada' => $arquivoFicha,
            ])->assertRedirect(route('estagios.show', $estagio))
            ->assertSessionHas('success');

        $estagio->refresh();
        $this->assertNotNull($estagio->ficha_assinada_path);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($estagio->ficha_assinada_path);

        // Aluno tenta baixar a ficha assinada -> Bloqueado (403)
        $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->get(route('estagios.download.ficha', $estagio))
            ->assertForbidden();

        // Supervisor tenta baixar pela rota do orientador -> Bloqueado (403)
        $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->get(route('estagios.download.ficha', $estagio))
            ->assertForbidden();

        // Somente Orientador baixa a ficha assinada -> 200 OK
        $resOrientador = $this->withSession(['usuario_id' => $dados['userOrientador']->user_ID])
            ->get(route('estagios.download.ficha', $estagio));
        $resOrientador->assertOk();
    }

    public function test_aluno_faz_upload_relatorio_estagio_e_orientador_recebe(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $arquivoRelatorio = \Illuminate\Http\UploadedFile::fake()->create('relatorio_estagio.pdf', 1024, 'application/pdf');

        // Supervisor tenta fazer upload do relatório -> Bloqueado (403)
        $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->post(route('estagios.upload.relatorio', $estagio), [
                'relatorio_estagio' => $arquivoRelatorio,
            ])->assertForbidden();

        // Aluno faz upload do relatório com sucesso
        $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->post(route('estagios.upload.relatorio', $estagio), [
                'relatorio_estagio' => $arquivoRelatorio,
            ])->assertRedirect(route('estagios.show', $estagio))
            ->assertSessionHas('success');

        $estagio->refresh();
        $this->assertNotNull($estagio->relatorio_estagio_path);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($estagio->relatorio_estagio_path);

        // Aluno tenta baixar o relatório pela rota do orientador -> Bloqueado (403)
        $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->get(route('estagios.download.relatorio', $estagio))
            ->assertForbidden();

        // Supervisor tenta baixar o relatório -> Bloqueado (403)
        $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->get(route('estagios.download.relatorio', $estagio))
            ->assertForbidden();

        // Somente Orientador baixa o relatório -> 200 OK
        $resOrientador = $this->withSession(['usuario_id' => $dados['userOrientador']->user_ID])
            ->get(route('estagios.download.relatorio', $estagio));
        $resOrientador->assertOk();
    }

    public function test_supervisor_salva_avaliacao_conceitual_e_orientador_salva_parecer(): void
    {
        $dados = $this->criarCenarioEstagio();
        $estagio = $dados['estagio'];

        $criterios = [
            '01' => 'A',
            '02' => 'B',
            '03' => 'A',
            '04' => 'A',
            '05' => 'B',
            '06' => 'A',
            '07' => 'A',
            '08' => 'B',
            '09' => 'A',
            '10' => 'A',
            '11' => 'A',
            '12' => 'B',
            '13' => 'A',
            '14' => 'A',
            '15' => 'B',
            '16' => 'A',
            '17' => 'A',
            '18' => 'B',
        ];

        // Aluno tenta salvar avaliação do supervisor -> 403
        $this->withSession(['usuario_id' => $dados['userAluno']->user_ID])
            ->post(route('estagios.avaliacao.supervisor', $estagio), [
                'criterios' => $criterios,
            ])->assertForbidden();

        // Supervisor salva avaliação dos 18 critérios com sucesso
        $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->post(route('estagios.avaliacao.supervisor', $estagio), [
                'criterios' => $criterios,
            ])->assertRedirect(route('estagios.show', $estagio))
            ->assertSessionHas('success');

        $estagio->refresh();
        $this->assertNotNull($estagio->avaliacao_supervisor);
        $this->assertEquals('A', $estagio->avaliacao_supervisor['01']);
        $this->assertEquals('B', $estagio->avaliacao_supervisor['02']);
        $this->assertNotNull($estagio->avaliacao_supervisor_em);

        // Supervisor tenta salvar avaliação do orientador -> 403
        $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->post(route('estagios.avaliacao.orientador', $estagio), [
                'nota' => 'A',
                'parecer' => 'Excelente trabalho.',
            ])->assertForbidden();

        // Orientador salva avaliação com nota e parecer
        $this->withSession(['usuario_id' => $dados['userOrientador']->user_ID])
            ->post(route('estagios.avaliacao.orientador', $estagio), [
                'nota' => 'A',
                'parecer' => 'Estagiário cumpriu com louvor todos os objetivos.',
            ])->assertRedirect(route('estagios.show', $estagio))
            ->assertSessionHas('success');

        $estagio->refresh();
        $this->assertEquals('A', $estagio->avaliacao_orientador_nota);
        $this->assertEquals('Estagiário cumpriu com louvor todos os objetivos.', $estagio->avaliacao_orientador_parecer);
        $this->assertNotNull($estagio->avaliacao_orientador_em);

        // Verifica se a planilha da ficha preenchida inclui os critérios e notas
        $service = app(\App\Services\FichaFrequenciaService::class);
        $spreadsheet = $service->preencherFicha($estagio);
        $sheet = $spreadsheet->getActiveSheet();

        // E25 é o critério 01 (Assiduidade)
        $this->assertEquals('A', $sheet->getCell('E25')->getValue());
        // S25 é o critério 07 (Iniciativa)
        $this->assertEquals('A', $sheet->getCell('S25')->getValue());
        // AD25 é o critério 13 (Desembaraço)
        $this->assertEquals('A', $sheet->getCell('AD25')->getValue());
        // X41 é o conceito do Orientador
        $this->assertEquals('A', $sheet->getCell('X41')->getValue());

        // A página estagios.show exibe os dados para ambos
        $viewSupervisor = $this->withSession(['usuario_id' => $dados['userSupervisor']->user_ID])
            ->get(route('estagios.show', $estagio));
        $viewSupervisor->assertOk();
        $viewSupervisor->assertSee('Avaliação Conceitual do Estagiário');
        $viewSupervisor->assertSee('Total de Presenças (C)');
        $viewSupervisor->assertSee('Carga Horária Total');

        $viewOrientador = $this->withSession(['usuario_id' => $dados['userOrientador']->user_ID])
            ->get(route('estagios.show', $estagio));
        $viewOrientador->assertOk();
        $viewOrientador->assertSee('Avaliação e Parecer do Professor Orientador');
        $viewOrientador->assertSee('Total de Presenças (C)');
        $viewOrientador->assertSee('Carga Horária Total');
    }
}
