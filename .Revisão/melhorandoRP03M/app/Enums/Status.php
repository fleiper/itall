<?php
namespace App\Enums;

enum Status: string{
    case AGUARDANDO = 'aguardando';
    case EM_EXECUCAO = 'em_execucao';
    case CONCLUIDA = 'concluida';
}