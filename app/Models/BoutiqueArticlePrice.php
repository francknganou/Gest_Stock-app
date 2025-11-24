<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoutiqueArticlePrice extends Model
{
    use HasFactory;

    protected $fillable = ['boutique_id','article_id','price'];
    public function boutique()
    { 
        return $this->belongsTo(Boutique::class); 
    }

    public function article()
    { 
        return $this->belongsTo(Article::class); 
    }
}
