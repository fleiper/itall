<?php

namespace App\Enums;

enum Status : string{

case EMPRESTADO = 'emprestado';
case DEVOLVIDO = 'devolvido';
case ATRASADO = 'atrasado';
}