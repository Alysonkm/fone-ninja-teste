<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produto extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'custo_medio',
        'preco_venda',
        'estoque',
    ];

    protected $casts = [
        'custo_medio' => 'decimal:2',
        'preco_venda' => 'decimal:2',
        'estoque' => 'integer',
    ];

    public function compraItems(): HasMany
    {
        return $this->hasMany(CompraItem::class);
    }

    public function vendaItems(): HasMany
    {
        return $this->hasMany(VendaItem::class);
    }
}
