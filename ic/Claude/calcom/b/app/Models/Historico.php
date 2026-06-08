<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    /**
     * Nome da tabela no banco.
     */
    protected $table = 'historicos';

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'expressao',
        'resultado',
    ];

    /**
     * Usamos apenas created_at (mapeado para criado_em).
     * updated_at é desativado pois o histórico é imutável.
     */
    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = null;

    /**
     * Conversão de tipos ao serializar.
     */
    protected $casts = [
        'criado_em' => 'datetime',
    ];
}