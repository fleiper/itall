<?php
namespace App\Enums;

enum Status: string{
    case AGUARDADO = "aguardado";
    case EM_PRODUCAO = "em_producao";
    case FINALZIADA = 'finalizada';
}