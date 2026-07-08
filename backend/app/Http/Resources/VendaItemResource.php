<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendaItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'produto' => new ProdutoResumoResource($this->whenLoaded('produto')),
            'quantidade' => $this->quantidade,
            'preco_unitario' => $this->preco_unitario,
            'custo_unitario' => $this->custo_unitario,
            'subtotal' => $this->subtotal,
            'lucro' => $this->lucro,
        ];
    }
}
