<?php
namespace App\Enum;
enum Status: string
{
    case PENDENTE = 'pendente';
    case EM_ANDAMENTO = 'em_andamento';
    case CONCLUIDA = 'concluida';
}