<?php

namespace App\Enums;

enum Status: string
{
    case ABERTA = 'aberta';
    case EXECUCAO = 'em_execucao';
    case FINALIZADA = 'finalizada';
}