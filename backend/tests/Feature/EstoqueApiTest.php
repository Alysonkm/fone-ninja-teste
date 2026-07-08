<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstoqueApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_fluxo_de_estoque_e_lucro(): void
    {
        $produto = $this->postJson('/api/produtos', [
            'nome' => 'Fone Bluetooth',
            'preco_venda' => 50,
        ])->assertCreated()->json();

        $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor X',
            'produtos' => [
                ['id' => $produto['id'], 'quantidade' => 10, 'preco_unitario' => 20],
                ['id' => $produto['id'], 'quantidade' => 10, 'preco_unitario' => 30],
            ],
        ])->assertCreated()->assertJsonPath('total', '500.00');

        $this->getJson('/api/produtos')
            ->assertOk()
            ->assertJsonPath('0.estoque', 20)
            ->assertJsonPath('0.custo_medio', '25.00');

        $venda = $this->postJson('/api/vendas', [
            'cliente' => 'Fulano da Silva',
            'produtos' => [
                ['id' => $produto['id'], 'quantidade' => 2, 'preco_unitario' => 50],
            ],
        ])->assertCreated()
            ->assertJsonPath('total', '100.00')
            ->assertJsonPath('lucro', '50.00')
            ->json();

        $this->getJson('/api/produtos')
            ->assertOk()
            ->assertJsonPath('0.estoque', 18);

        $this->postJson("/api/vendas/{$venda['id']}/cancelar")
            ->assertOk()
            ->assertJsonPath('status', 'cancelada');

        $this->getJson('/api/produtos')
            ->assertOk()
            ->assertJsonPath('0.estoque', 20);
    }

    public function test_venda_valida_estoque_disponivel(): void
    {
        $produto = $this->postJson('/api/produtos', [
            'nome' => 'Cabo USB',
            'preco_venda' => 25,
        ])->assertCreated()->json();

        $this->postJson('/api/vendas', [
            'cliente' => 'Cliente Teste',
            'produtos' => [
                ['id' => $produto['id'], 'quantidade' => 1, 'preco_unitario' => 25],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('produtos');
    }

    public function test_produto_excluido_nao_aparece_na_listagem(): void
    {
        $produto = $this->postJson('/api/produtos', [
            'nome' => 'Produto Inativo',
            'preco_venda' => 30,
        ])->assertCreated()->json();

        $this->deleteJson("/api/produtos/{$produto['id']}")
            ->assertOk()
            ->assertJsonPath('message', 'Produto excluido com sucesso.');

        $this->assertSoftDeleted('produtos', [
            'id' => $produto['id'],
        ]);

        $this->getJson('/api/produtos')
            ->assertOk()
            ->assertJsonCount(0);

        $this->postJson('/api/compras', [
            'fornecedor' => 'Fornecedor X',
            'produtos' => [
                ['id' => $produto['id'], 'quantidade' => 1, 'preco_unitario' => 10],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('produtos.0.id');
    }
}
