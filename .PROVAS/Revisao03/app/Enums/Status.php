<?php

namespace App\Enums;

enum Status: string
{
    case AGUARDANDO = "aguardando";
    case EM_PRODUCAO = "em_producao";

    case FINALIZADA = "finalizada";
}
