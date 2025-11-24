<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['nom','email','boutique_id','user_id'];
    
    public function boutique()
    {
        return $this->belongsTo(Boutique::class);
    }

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
