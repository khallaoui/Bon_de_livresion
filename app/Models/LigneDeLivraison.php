<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneDeLivraison extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'quantite_product',
        'livraison_id',
        'prix_product',
        
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function bonLivraison()
    {
        return $this->belongsTo(Product::class);
    }
}
