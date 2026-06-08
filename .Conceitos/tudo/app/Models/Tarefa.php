<?php

namespace App\Models;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'prazo',
        'prioridade',
        'user_id',
        'status'
    ];
    protected $attributes = [
        'status' => 'pendente'
    ];
    public function casts(): array
    {
        return [
            'status' => Status::class,
            'prioridade' => Prioridade::class
        ];
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subtarefa()
    {
        return $this->hasMany(Sub::class, 'tarefa_id');
    }
    public function equipeApoio()
    {
        return $this->belongsToMany(User::class, 'tarefa_usuario');
    }

    //refazer mil vezes
    public function scopePrioridade(Builder $query, string $prioridade): Builder
    {
        return $query->where('prioridade', $prioridade);
    }
    public function scopeEquipe(Builder $query, string $equipe): Builder
    {
        return $query->whereHas('user', function ($query) use ($equipe) {
            $query->where('equipe', $equipe);
        });
    }
    public function scopePrazo(Builder $query, string $data): Builder
    {
        return $query->WhereDate('prazo', '<=', $data);
    }
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    //ordenagem
    public function scopeOrdenacao($query, string $ordem, string $campo)
    {
        //começa inseridos os campos que podem ser escolhidos como forma de filtro
        $permitidos = ['prazo', 'prioridade', 'nome', 'status'];
        //se a variavel em campo não for uma das inseridas em 'permitidos'
        if (!in_array($campo, $permitidos)) {
            $campo = 'prazo';
        }
        //transcrevendo letra maiscula em minuscula com ternario decidindo qual informação
        $ordem = strtolower($ordem) === 'desc' ? 'desc' : 'asc';

        //se for campo prioridade, monte a ordem de prioridade com base no ternario asc
        if ($campo === 'prioridade') {
            $raw = $ordem === 'asc' ? "FIELD(prioridade, 'alta', 'media', 'baixa')" : "FIELD(prioridade, 'baixa', 'media', 'alta')";
            return $query->orderByRaw($raw);
        }
        return $query->orderBy($campo, $ordem);
    }

    //filtragem
    public function scopeFiltros($query, array $filtros)
    {
        return $query
            ->when($filtros['prioridade'] ?? null, fn($query, $dados) => $query->where('prioridade', $dados))
            ->when($filtros['status'] ?? null, fn($query, $dados) => $query->where('status', $dados))
            ->when($filtros['equipe'] ?? null, fn($query, $info) => $query->whereHas('equipeApoio', fn($user) => $user->where('equipe', $info)))
            ->when(isset($filtros['data_inicio'], $filtros['data_fim']), fn($query) => $query->whereBetween(
                'prazo',
                [
                    $filtros['data_inicio'],
                    $filtros['data_fim']
                ]
            ));
    }

    //não sei porque precisa
    public function scopeUsuario($query, int $userId){
        return $query->where('user_id', $userId);
    }
}
