<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [

        'empresa_id',

        'nome_en',
        'nome_fr',

        'gtin',

        'descricao_en',
        'descricao_fr',

        'marca',

        'origem',

        'peso_embalado',

        'peso_liquido',

        'conteudo_liquido',

        'unidade_medida',

        'oculto',

        'imagem'
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function scopeFiltragem(Builder $query,array $filtros = []): Builder {
        return $query->when($filtros['query'] ?? null, function ($query, $pesquisa) {
                $query->where(function ($query) use ($pesquisa) {

                    $query->where(
                        'nome_en',
                        'like',
                        "%{$pesquisa}%"
                    )

                        ->orWhere(
                            'nome_fr',
                            'like',
                            "%{$pesquisa}%"
                        )

                        ->orWhere(
                            'descricao_en',
                            'like',
                            "%{$pesquisa}%"
                        )

                        ->orWhere(
                            'descricao_fr',
                            'like',
                            "%{$pesquisa}%"
                        )

                        ->orWhere(
                            'marca',
                            'like',
                            "%{$pesquisa}%"
                        );
                });
            }
        );
    }
}
