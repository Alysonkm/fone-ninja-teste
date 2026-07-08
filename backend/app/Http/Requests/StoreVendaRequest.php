<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesProdutosItens;
use Illuminate\Foundation\Http\FormRequest;

class StoreVendaRequest extends FormRequest
{
    use ValidatesProdutosItens;

    public function rules(): array
    {
        return array_merge([
            'cliente' => ['required', 'string', 'min:3', 'max:255'],
        ], $this->produtoItensRules());
    }
}
