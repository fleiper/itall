<?php

namespace App\Enums;

enum Prioridade:string{
    case ALTA = 'alta';
    case BAIXA = 'baixa';
    case MEDIA = 'media';
}