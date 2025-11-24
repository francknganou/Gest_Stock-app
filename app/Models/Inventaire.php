<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'user_id',
        'boutique_id',
        'magasin_id',
        'date',
        'commentaire',
        'article_id',
        'reference_code',
        'quantite_stock',
        'quantite_commandee',
        'prix_unitaire',
        'valeur_totale',
        'categorie_id',
        'emplacement',
        'etat',
        'date_acquisition',
        'proprietaire',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function magasin()
    {
        return $this->belongsTo(Magasin::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

}
