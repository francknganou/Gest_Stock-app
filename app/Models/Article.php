<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = ['reference', 'nom', 'stock_initial'];

    protected static function boot()
    {
        parent::boot();

        // Auto-générer une référence si absente lors de la création
        static::creating(function ($article) {
            if (empty($article->reference)) {
                // Générateur simple et unique
                $article->reference = 'ART-' . Str::upper(Str::random(8));
                // Ou, si tu préfères : $article->reference = (string) Str::uuid();
            }
        });
    }
    use HasFactory;

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    public function boutiquePrices() {
        return $this->hasMany(\App\Models\BoutiqueArticlePrice::class);
    }
    
    public function priceForBoutique($boutiqueId) {
        $bp = $this->boutiquePrices->firstWhere('boutique_id', $boutiqueId);
        return $bp->price ?? $this->base_price;
    }
}
