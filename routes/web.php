<?php

use App\Http\Controllers\Admin\DataController as AdminDataController;
use App\Http\Controllers\Admin\EmpresasController as AdminEmpresasController;
use App\Http\Controllers\Admin\SimuladorController as AdminSimuladorController;
use App\Http\Controllers\Admin\TablesController;
use App\Http\Controllers\Admin\UsuariosController;
use App\Http\Controllers\Aluno\PerfilController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Empresa\EmpresaController;
use App\Http\Controllers\Estagio\EstagioController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\Estagio\JornadaEstagioController;
use App\Http\Controllers\Estagio\PresencaController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SessionAuthMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Redirecionamento da raiz e Home pública
Route::get('/', function (Request $request) {
    return $request->session()->has('usuario_id')
        ? redirect()->route('dashboard')
        : redirect('/home');
});

Route::get('/home', function (Request $request) {
    return $request->session()->has('usuario_id')
        ? redirect()->route('dashboard')
        : view('home');
});

// Autenticação (Login / Logout)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware(SessionAuthMiddleware::class)
    ->name('logout');

// Cadastro
Route::get('/cadastro/{tipo?}', [RegisterController::class, 'showRegistrationForm'])->name('cadastro');
Route::post('/cadastro', [RegisterController::class, 'register']);

// Rotas Públicas (acessíveis sem login)
Route::get('/tutorial', [TutorialController::class, 'index'])->name('tutorial');
Route::post('/tutorial/etapa/{etapa}/toggle', [TutorialController::class, 'toggleEtapa'])->name('tutorial.toggle');
Route::get('/empresas', [EmpresaController::class, 'index'])->name('empresas.index');
Route::get('/ficha-frequencia', [EstagioController::class, 'downloadMinhaFicha'])->name('ficha.download');

// Rotas Autenticadas (Alunos, Professores, Orientadores, Supervisores)
Route::middleware(['web', SessionAuthMiddleware::class])->group(function () {
    Route::redirect('/aluno', '/dashboard');
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil');
    Route::post('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/senha', [PerfilController::class, 'updateSenha'])->name('perfil.senha');
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');

    // Gestão de Estágios e Presenças
    Route::get('/controle-horas', [EstagioController::class, 'index'])->name('controle-horas');
    Route::get('/estagios', [EstagioController::class, 'index'])->name('estagios.index');
    Route::post('/estagios', [EstagioController::class, 'store'])->name('estagios.store');
    Route::get('/estagios/{estagioId}', [EstagioController::class, 'show'])
        ->whereNumber('estagioId')
        ->name('estagios.show');
    Route::get('/estagios/{estagioId}/ficha-frequencia', [EstagioController::class, 'downloadFicha'])
        ->whereNumber('estagioId')
        ->name('estagios.ficha');
    Route::post('/estagios/{estagioId}/upload-ficha-assinada', [EstagioController::class, 'uploadFichaAssinada'])
        ->whereNumber('estagioId')
        ->name('estagios.upload.ficha');
    Route::post('/estagios/{estagioId}/upload-relatorio', [EstagioController::class, 'uploadRelatorio'])
        ->whereNumber('estagioId')
        ->name('estagios.upload.relatorio');
    Route::get('/estagios/{estagioId}/download-ficha-assinada', [EstagioController::class, 'downloadFichaAssinada'])
        ->whereNumber('estagioId')
        ->name('estagios.download.ficha');
    Route::get('/estagios/{estagioId}/download-relatorio', [EstagioController::class, 'downloadRelatorio'])
        ->whereNumber('estagioId')
        ->name('estagios.download.relatorio');
    Route::post('/estagios/{estagioId}/avaliacao-supervisor', [EstagioController::class, 'salvarAvaliacaoSupervisor'])
        ->whereNumber('estagioId')
        ->name('estagios.avaliacao.supervisor');
    Route::post('/estagios/{estagioId}/avaliacao-orientador', [EstagioController::class, 'salvarAvaliacaoOrientador'])
        ->whereNumber('estagioId')
        ->name('estagios.avaliacao.orientador');
    Route::post('/estagios/{estagioId}/finalizar', [EstagioController::class, 'finalizar'])
        ->whereNumber('estagioId')
        ->name('estagios.finalizar');
    Route::post('/estagios/{estagioId}/supervisor', [EstagioController::class, 'atribuirSupervisor'])
        ->whereNumber('estagioId')
        ->name('estagios.supervisor.store');
    Route::post('/estagios/{estagioId}/jornada', [JornadaEstagioController::class, 'store'])
        ->whereNumber('estagioId')
        ->name('estagios.jornada.store');
    Route::post('/estagios/{estagioId}/presencas', [PresencaController::class, 'store'])
        ->whereNumber('estagioId')
        ->name('estagios.presencas.store');
    Route::post('/presencas/{presencaId}/aprovar', [PresencaController::class, 'aprovar'])
        ->whereNumber('presencaId')
        ->name('presencas.aprovar');
    Route::post('/presencas/{presencaId}/recusar', [PresencaController::class, 'recusar'])
        ->whereNumber('presencaId')
        ->name('presencas.recusar');
});

// Rotas Administrativas
Route::prefix('admin')->middleware(AdminMiddleware::class)->group(function () {
    // Gestão de Empresas e Convênios
    Route::get('empresas', [AdminEmpresasController::class, 'index'])->name('admin.empresas');
    Route::post('empresas/importar', [AdminEmpresasController::class, 'importar'])->name('admin.empresas.importar');
    Route::post('empresas/limpar', [AdminEmpresasController::class, 'limpar'])->name('admin.empresas.limpar');
    Route::post('empresas/enriquecer-lote', [AdminEmpresasController::class, 'enriquecerLote'])->name('admin.empresas.enriquecer_lote');
    Route::post('empresas/salvar-seeder', [AdminEmpresasController::class, 'salvarSeeder'])->name('admin.empresas.salvar_seeder');
    Route::get('empresas/download-csv/{arquivo}', [AdminEmpresasController::class, 'downloadCsv'])->name('admin.empresas.download_csv');
    Route::get('empresas/exportar-csv', [AdminEmpresasController::class, 'exportarBancoCsv'])->name('admin.empresas.exportar_csv');

    // Gestão de Usuários
    Route::view('usuarios', 'admin.usuarios.index')->name('admin.usuarios');
    Route::view('usuarios/create', 'admin.usuarios.create')->name('admin.usuarios.create');
    Route::get('usuarios/{id}/edit', fn ($id) => view('admin.usuarios.edit', ['id' => $id]))->name('admin.usuarios.edit');

    // Visualizador de Tabelas
    Route::view('tables', 'admin.tables.index')->name('admin.tables');
    Route::get('api/tables', [TablesController::class, 'listTables']);
    Route::get('api/tables/{table}', [TablesController::class, 'rows']);
    Route::delete('api/dados', [AdminDataController::class, 'destroy']);
    Route::post('api/otimizar-banco', function (\App\Services\DatabaseOptimizationService $service) {
        $resultado = $service->verificarEOtimizar();
        return response()->json($resultado);
    })->name('admin.otimizar.banco');

    // Simulador Multi-Papel 100% Sandbox Fictício (Admin)
    Route::get('simulador', [AdminSimuladorController::class, 'index'])->name('admin.simulador');
    Route::post('simulador/jornada', [AdminSimuladorController::class, 'salvarJornada'])->name('admin.simulador.salvar.jornada');
    Route::post('simulador/presenca', [AdminSimuladorController::class, 'lancarFrequencia'])->name('admin.simulador.lancar.frequencia');
    Route::post('simulador/lote', [AdminSimuladorController::class, 'gerarLoteFrequencia'])->name('admin.simulador.gerar.lote');
    Route::post('simulador/presencas/{presencaId}/decidir', [AdminSimuladorController::class, 'decidirPresenca'])->name('admin.simulador.decidir.presenca');
    Route::delete('simulador/presencas/{presencaId}', [AdminSimuladorController::class, 'excluirPresenca'])->name('admin.simulador.excluir.presenca');
    Route::post('simulador/supervisor-avaliacao', [AdminSimuladorController::class, 'salvarAvaliacaoSupervisor'])->name('admin.simulador.avaliacao.supervisor');
    Route::post('simulador/orientador-avaliacao', [AdminSimuladorController::class, 'salvarAvaliacaoOrientador'])->name('admin.simulador.avaliacao.orientador');
    Route::get('simulador/exportar-ficha', [AdminSimuladorController::class, 'exportarFicha'])->name('admin.simulador.exportar.ficha');
    Route::post('simulador/upload', [AdminSimuladorController::class, 'uploadSimulado'])->name('admin.simulador.upload');
    Route::post('simulador/limpar-frequencias', [AdminSimuladorController::class, 'limparFrequencias'])->name('admin.simulador.limpar.frequencias');
    Route::post('simulador/resetar', [AdminSimuladorController::class, 'resetarSimulacao'])->name('admin.simulador.resetar');

    // API de Usuários para CRUD dinâmico
    Route::get('api/usuarios', [UsuariosController::class, 'index']);
    Route::post('api/usuarios', [UsuariosController::class, 'store']);
    Route::get('api/usuarios/{id}', [UsuariosController::class, 'show']);
    Route::put('api/usuarios/{id}', [UsuariosController::class, 'update']);
    Route::delete('api/usuarios/{id}', [UsuariosController::class, 'destroy']);
});
