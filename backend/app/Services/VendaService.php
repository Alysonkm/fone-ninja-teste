<?php

namespace App\Services;

use App\Models\Produto;
use App\Models\Venda;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VendaService
{
    public function registrar(array $dados): Venda
    {
        return DB::transaction(function () use ($dados) {
            $venda = Venda::create([
                'cliente' => $dados['cliente'],
                'total' => 0,
                'lucro' => 0,
                'status' => 'concluida',
            ]);

            $total = 0;
            $lucroTotal = 0;

            foreach ($dados['produtos'] as $item) {
                $produto = Produto::query()->whereKey($item['id'])->lockForUpdate()->firstOrFail();
                [$subtotal, $lucro] = $this->registrarItem($venda, $produto, $item);

                $total += $subtotal;
                $lucroTotal += $lucro;
            }

            $venda->update([
                'total' => round($total, 2),
                'lucro' => round($lucroTotal, 2),
            ]);

            return $venda->load('itens.produto:id,nome');
        });
    }

    public function cancelar(Venda $venda): Venda
    {
        return DB::transaction(function () use ($venda) {
            $venda->load('itens');

            foreach ($venda->itens as $item) {
                Produto::query()
                    ->whereKey($item->produto_id)
                    ->lockForUpdate()
                    ->increment('estoque', $item->quantidade);
            }

            $venda->update([
                'status' => 'cancelada',
                'cancelada_em' => now(),
            ]);

            return $venda->load('itens.produto:id,nome');
        });
    }

    private function registrarItem(Venda $venda, Produto $produto, array $item): array
    {
        $quantidade = (int) $item['quantidade'];

        if ($produto->estoque < $quantidade) {
            throw ValidationException::withMessages([
                'produtos' => "Estoque insuficiente para {$produto->nome}.",
            ]);
        }

        $precoUnitario = round((float) $item['preco_unitario'], 2);
        $custoUnitario = round((float) $produto->custo_medio, 2);
        $subtotal = round($quantidade * $precoUnitario, 2);
        $lucro = round(($precoUnitario - $custoUnitario) * $quantidade, 2);

        $venda->itens()->create([
            'produto_id' => $produto->id,
            'quantidade' => $quantidade,
            'preco_unitario' => $precoUnitario,
            'custo_unitario' => $custoUnitario,
            'subtotal' => $subtotal,
            'lucro' => $lucro,
        ]);

        $produto->decrement('estoque', $quantidade);

        return [$subtotal, $lucro];
    }
}
