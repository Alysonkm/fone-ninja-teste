<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cliente' => $this->cliente,
            'total' => $this->total,
            'lucro' => $this->lucro,
            'status' => $this->status,
            'cancelada_em' => $this->cancelada_em,
            'itens' => VendaItemResource::collection($this->whenLoaded('itens')),
            'created_at' => $this->created_at,
        ];
    }
}
