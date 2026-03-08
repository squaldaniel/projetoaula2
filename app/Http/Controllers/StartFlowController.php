<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosModel;


class StartFlowController extends Controller
{
    public function index()
    {
        return view('p1');
    }
    public function save(Request $request)
    {
        UsuariosModel::create([
            'nome' => $request->nome,
            'sobrenome' => $request->sobrenome
        ]);
        
        return "inserido com sucesso!";
    }
}
