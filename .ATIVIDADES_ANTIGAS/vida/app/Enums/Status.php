<?php
namespace App\Enums;

enum Status: string{
    //respostas possiveis para enums
    case ABERTA = "aberta";
    case EM_EXECUCAO = "em_execucao";
    case FINALIZADA = "finalizada";
}