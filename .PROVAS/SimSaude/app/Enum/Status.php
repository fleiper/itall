<?php

namespace App\Enum;

enum Status: string{
    case AGENDADO = "agendado";
    case EM_ATENDIMENTO = "em_atendimento";
    case CONCLUIDO = "concluido";
}