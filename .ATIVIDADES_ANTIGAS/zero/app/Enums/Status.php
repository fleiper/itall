<?php

namespace App\Enums;

enum Status: string
{
    case PENDENTE = 'pendente';
    case ANDAMENTO = 'andamento';
    case CONCLUIDA = 'concluida';

    public function label(): string
    {
        return match($this) {
            self::PENDENTE => 'a fazer',
            self::ANDAMENTO => 'em andamento',
            self::CONCLUIDA => 'concluida',
        };
    }
}