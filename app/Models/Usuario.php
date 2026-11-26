<?php

namespace App\Models;

use App\Services\UsuarioService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'user_ID';
    public $timestamps = false;
    protected $fillable = ['Nome', 'Email', 'Senha', 'cpf', 'atribuicao_id', 'ativo'];
    protected $casts = [
        'ativo' => 'boolean',
    ];
    protected $appends = ['tipo', 'atribuicao', 'matricula', 'siape', 'curso', 'cargo', 'empresa', 'status_texto', 'ativo_badge_class'];

    public function aluno(): HasOne
    {
        return $this->hasOne(Aluno::class, 'user_id', 'user_ID');
    }

    public function orientador(): HasOne
    {
        return $this->hasOne(Orientador::class, 'user_ID', 'user_ID');
    }

    public function supervisor(): HasOne
    {
        return $this->hasOne(Supervisor::class, 'user_ID', 'user_ID');
    }

    public function tutorialProgressos(): HasMany
    {
        return $this->hasMany(TutorialProgresso::class, 'usuario_id', 'user_ID');
    }

    public function getTipoAttribute(): string
    {
        $tipo = DB::table('atribuicoes')
            ->where('Atribuicao_ID', $this->atribuicao_id)
            ->value('Nome_atribuicao');

        return strtolower((string) ($tipo ?? 'aluno'));
    }

    public function getAtribuicaoAttribute(): string
    {
        return $this->tipo;
    }

    public function getMatriculaAttribute(): ?string
    {
        return DB::table('alunos')
            ->where('user_id', $this->user_ID)
            ->value('matricula');
    }

    public function getCursoAttribute(): ?string
    {
        return DB::table('alunos')
            ->where('user_id', $this->user_ID)
            ->value('curso');
    }

    public function getSiapeAttribute(): ?string
    {
        return DB::table('orientadores')
            ->where('user_ID', $this->user_ID)
            ->value('siape');
    }

    public function getCargoAttribute(): ?string
    {
        return DB::table('supervisores')
            ->where('user_ID', $this->user_ID)
            ->value('cargo');
    }

    public function getEmpresaAttribute(): ?string
    {
        return DB::table('supervisores')
            ->where('user_ID', $this->user_ID)
            ->value('empresa');
    }

    public function getStatusTextoAttribute(): string
    {
        return ($this->ativo ?? true) ? 'Ativo' : 'Inativo';
    }

    public function getAtivoBadgeClassAttribute(): string
    {
        return ($this->ativo ?? true)
            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/60'
            : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700';
    }

    public function setCpfAttribute($value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['cpf'] = null;
            return;
        }

        $formatted = UsuarioService::formatCpf((string) $value);
        $this->attributes['cpf'] = $formatted ?? (string) $value;
    }
}
