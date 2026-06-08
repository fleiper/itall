<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Produto;

class DashboardController extends Controller
{
    public function index(){
        $empresas = Empresa::all();
        $produtos = Produto::all();
        return view('dashboard.index', compact('empresas', 'produtos'));
    }
}
