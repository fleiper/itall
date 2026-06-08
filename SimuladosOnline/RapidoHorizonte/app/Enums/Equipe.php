<?php

namespace App\Enums;

enum Equipe : string{
    case GERENTE = 'gerente';
    case CAMINHAO = 'motorista de pesados';
    case CARRO = 'motorista de leves';
}