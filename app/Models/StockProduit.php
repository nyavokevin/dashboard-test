<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class StockProduit extends Model
{
    /** @use HasFactory<\Database\Factories\StockProduitFactory> */
    use HasFactory;

    protected $fillable = [
        'produit_id',
        'quantity',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
}
