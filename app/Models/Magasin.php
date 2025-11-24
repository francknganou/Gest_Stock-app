<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magasin extends Model
{
    protected $fillable = ['nom','localisation','user_id'];

    public function user()    { return $this->belongsTo(User::class); }
    public function mouvements() { return $this->hasMany(Mouvement::class); }
}
