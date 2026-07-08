<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;

class CompraService
{
    public function registrar(array $dados): Compra
    {
        return DB::transaction(function () use ($dados) {
            $compra = Compra::create([
                'fornecedor' => $dados['fornecedor'],
                'total' => 0,
            ]);

            $total = 0;

            foreach ($dados['produtos'] as $item) {
                $produto = Produto::query()->whereKey($item['id'])->lockForUpdate()->firstOrFail();
                $total += $this->registrarItem($compra, $produto, $item);
            }

            $compra->update(['total' => round($total, 2)]);

            return $compra->load('itens.produto:id,nome');
        });
    }

    private function registrarItem(Compra $compra, Produto $produto, array $item): float
    {
        $quantidade = (int) $item['quantidade'];
        $precoUnitario = round((float) $item['preco_unitario'], 2);
        $subtotal = round($quantidade * $precoUnitario, 2);

        $estoqueAtual = (int) $produto->estoque;
        $novoEstoque = $estoqueAtual + $quantidade;
        $custoAtual = (float) $produto->custo_medio;
        $novoCustoMedio = round((($estoqueAtual * $custoAtual) + $subtotal) / $novoEstoque, 2);

        $compra->itens()->create([
            'produto_id' => $produto->id,
            'quantidade' => $quantidade,
            'preco_unitario' => $precoUnitario,
            'subtotal' => $subtotal,
        ]);

        $produto->update([
            'estoque' => $novoEstoque,
            'custo_medio' => $novoCustoMedio,
        ]);

        return $subtotal;
    }
}
