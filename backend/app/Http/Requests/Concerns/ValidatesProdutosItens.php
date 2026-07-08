<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesProdutosItens
{
    protected function produtoItensRules(): array
    {
        return [
            'produtos' => ['required', 'array', 'min:1'],
            'produtos.*.id' => ['required', 'integer', Rule::exists('produtos', 'id')->whereNull('deleted_at')],
            'produtos.*.quantidade' => ['required', 'integer', 'min:1'],
            'produtos.*.preco_unitario' => ['required', 'numeric', 'gt:0'],
        ];
    }
}
