<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProdutoResource;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::query()
            ->select('id', 'nome', 'custo_medio', 'preco_venda', 'estoque')
            ->orderBy('nome')
            ->get();

        return ProdutoResource::collection($produtos);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:255'],
            'preco_venda' => ['required', 'numeric', 'gt:0'],
        ]);

        $produto = Produto::create([
            'nome' => $dados['nome'],
            'preco_venda' => $dados['preco_venda'],
            'custo_medio' => 0,
            'estoque' => 0,
        ]);

        return (new ProdutoResource($produto))->response()->setStatusCode(201);
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return response()->json(['message' => 'Produto excluido com sucesso.']);
    }
}
