<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonLivraison extends Model
{
    use HasFactory;
    protected $fillable = [
        
        'quantite_gauche',
        'axe_gauche',
        'cylindre_gauche',
        'sphere_gauche',
        // 'product_gauche',
        // 'category_gauche',
        'quantite_droit',
        'axe_droit',
        'cylindre_droit',
        'sphere_droit',
        // 'product_droit',
        // 'category_droit',
        'name_client',
        'prix_total',
        'matricule',
        'date_livraison',
    ];

    public function ligne_de_livraisons( )
    {
return $this->hasMany(LigneDeLivraison::class);
    }
   
    public function category_droitt()
    {
        return $this->belongsTo(Category::class, 'category_droit');
    }

    public function category_gauchee()
    {
        return $this->belongsTo(Category::class, 'category_gauche');
    }

    public function product_droitt()
    {
        return $this->belongsTo(Product::class, 'product_droit');
    }

    public function product_gauchee()
    {
        return $this->belongsTo(Product::class, 'product_gauche');
    }
    public function listfacture()
    {
        return $this->belongsTo(ListFacture::class);
    }
   
}
