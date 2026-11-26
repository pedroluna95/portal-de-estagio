<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Orientador;
use App\Models\Supervisor;
use App\Models\Usuario;
use App\Services\UsuarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PerfilController extends Controller
{
    /**
     * Exibe o perfil do usuário logado.
     */
    public function show(Request $request)
    {
        $usuario = Usuario::with(['aluno', 'orientador', 'supervisor'])->findOrFail($request->session()->get('usuario_id'));

        return view('aluno.perfil', [
            'usuario'    => $usuario,
            'cursoAluno' => $usuario->curso,
        ]);
    }

    /**
     * Atualiza os dados cadastrais do perfil do próprio usuário logado.
     */
    public function update(Request $request)
    {
        $usuarioId = $request->session()->get('usuario_id');
        $usuario = Usuario::findOrFail($usuarioId);
        $tipo = $usuario->tipo;

        $regras = [
            'nome'  => ['required', 'string', 'min:3', 'max:60'],
            'email' => [
                'required',
                'email',
                'max:45',
                Rule::unique('usuarios', 'Email')->ignore($usuario->user_ID, 'user_ID'),
            ],
            'cpf'   => ['nullable', 'string'],
        ];

        if ($tipo === 'aluno') {
            $regras['matricula'] = [
                'required',
                'string',
                'max:30',
                Rule::unique('alunos', 'matricula')->ignore($usuario->user_ID, 'user_id'),
            ];
            $regras['curso'] = ['required', 'string', 'in:Informatica,Automacao Industrial'];
        } elseif ($tipo === 'orientador') {
            $orientadorId = $usuario->orientador?->orientador_ID;
            $regras['siape'] = [
                'required',
                'string',
                'regex:/^\d{7,8}$/',
                Rule::unique('orientadores', 'siape')->ignore($orientadorId, 'orientador_ID'),
            ];
        } elseif ($tipo === 'supervisor') {
            $regras['cargo'] = ['nullable', 'string', 'max:100'];
            $regras['empresa'] = ['nullable', 'string', 'max:150'];
        }

        $dados = $request->validate($regras, [
            'nome.required' => 'O nome completo é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está sendo utilizado por outro usuário.',
            'matricula.required' => 'A matrícula é obrigatória.',
            'matricula.unique' => 'Esta matrícula já está em uso.',
            'curso.required' => 'O curso é obrigatório.',
            'curso.in' => 'Selecione um curso válido.',
            'siape.required' => 'O número SIAPE é obrigatório.',
            'siape.regex' => 'O SIAPE deve conter 7 ou 8 dígitos numéricos.',
            'siape.unique' => 'Este número SIAPE já está cadastrado.',
        ]);

        // Validação e formatação de CPF se fornecido
        $cpfFormatado = null;
        if (! empty($dados['cpf'])) {
            $cpfLimpo = preg_replace('/\D/', '', $dados['cpf']);
            if (! UsuarioService::isValidCpf($cpfLimpo)) {
                throw ValidationException::withMessages([
                    'cpf' => 'O CPF informado é inválido.',
                ]);
            }
            $cpfFormatado = UsuarioService::formatCpf($cpfLimpo);
        }

        DB::transaction(function () use ($usuario, $dados, $tipo, $cpfFormatado) {
            $usuario->Nome = trim($dados['nome']);
            $usuario->Email = trim(strtolower($dados['email']));
            if ($cpfFormatado !== null || array_key_exists('cpf', $dados)) {
                $usuario->cpf = $cpfFormatado;
            }
            $usuario->save();

            if ($tipo === 'aluno') {
                Aluno::updateOrCreate(
                    ['user_id' => $usuario->user_ID],
                    [
                        'nome' => $usuario->Nome,
                        'matricula' => trim($dados['matricula']),
                        'curso' => $dados['curso'],
                    ]
                );
            } elseif ($tipo === 'orientador') {
                Orientador::updateOrCreate(
                    ['user_ID' => $usuario->user_ID],
                    [
                        'siape' => trim($dados['siape']),
                    ]
                );
            } elseif ($tipo === 'supervisor') {
                Supervisor::updateOrCreate(
                    ['user_ID' => $usuario->user_ID],
                    [
                        'cargo' => ! empty($dados['cargo']) ? trim($dados['cargo']) : null,
                        'empresa' => ! empty($dados['empresa']) ? trim($dados['empresa']) : null,
                    ]
                );
            }
        });

        // Recarrega atributos frescos e sincroniza sessão do usuário
        $usuario->refresh();

        $request->session()->put([
            'usuario_nome'   => $usuario->Nome,
            'user_name'      => $usuario->Nome,
            'user_email'     => $usuario->Email,
            'user_cpf'       => $usuario->cpf ?? '',
            'user_matricula' => $usuario->matricula ?? '',
            'user_siape'     => $usuario->siape ?? '',
        ]);

        return redirect()->route('perfil')->with('success', 'Seus dados foram atualizados com sucesso!');
    }

    /**
     * Atualiza a senha do próprio usuário logado.
     */
    public function updateSenha(Request $request)
    {
        $dados = $request->validate([
            'senha_atual'                => ['required', 'string'],
            'nova_senha'                 => ['required', 'string', 'min:6'],
            'nova_senha_confirmation'    => ['required', 'same:nova_senha'],
        ], [
            'senha_atual.required'             => 'A senha atual é obrigatória.',
            'nova_senha.required'              => 'A nova senha é obrigatória.',
            'nova_senha.min'                   => 'A nova senha deve ter no mínimo 6 caracteres.',
            'nova_senha_confirmation.required' => 'A confirmação da nova senha é obrigatória.',
            'nova_senha_confirmation.same'     => 'A confirmação de senha não confere.',
        ]);

        $usuario = Usuario::findOrFail($request->session()->get('usuario_id'));

        if (! Hash::check($dados['senha_atual'], $usuario->Senha)) {
            throw ValidationException::withMessages([
                'senha_atual' => 'A senha atual informada está incorreta.',
            ]);
        }

        $usuario->Senha = Hash::make($dados['nova_senha']);
        $usuario->save();

        return redirect()->route('perfil')->with('success', 'Sua senha foi alterada com sucesso!');
    }
}

