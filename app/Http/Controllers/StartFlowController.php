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
        try {
            UsuariosModel::create([
                'nome' => $request->nome,
                'sobrenome' => $request->sobrenome
            ]);
            return redirect()->back()->with([
                'success' => 'Sucesso ao cadastrar'
            ]);
        } catch (\Throwable $th) {
            return response()->json(
                [
                    'message' => $th->getMessage()
                ], 500);
        }
    }
    public function listar()
    {
        $cadastros = UsuariosModel::get()->toArray();
        // declara uma variavel no indice array e essa variavel
        // estará na view com o nome declarado. exemplo 'usuarios'
        return view('listar')->with('usuarios', $cadastros);;
    }
    public function edit($id)
    {
        $user = UsuariosModel::where('id', $id)->get()->toArray();
        return ['usuarios' => $user];
    }
}
