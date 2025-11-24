<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    // Table associée
    protected $table = 'categories';

    // Champs modifiables en masse
    protected $fillable = [
        'nom',
        'description',
    ];

    /**
     * Relation : une catégorie contient plusieurs articles
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
