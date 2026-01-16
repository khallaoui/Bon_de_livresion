<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListFacture extends Model
{
    use HasFactory;
    protected $fillable = [
        'commande_par',
        'facture_a',
        'matricule',
        'TVA',
        'prix_ht',
       
        
    ];

    public function bonlivraisons()
    {
        return $this->hasMany(BonLivraison::class);
    }
}
