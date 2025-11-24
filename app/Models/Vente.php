<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model 
{
    protected $fillable = [
        'boutique_id',
        'user_id',
        'client',
        'total_ht',
        'total_ttc',
        'date',
    ];

    public $timestamps = true;

    protected $casts = [
        'date'=>'datetime',
        'quantite'=>'integer',
        'prix_unitaire'=>'decimal:2',
        'total_ht'=>'decimal:2',
        'total_ttc'=>'decimal:2',
    ];

    use HasFactory;


    public function boutique()
    {
        return $this->belongsTo(Boutique::class); 
    }


    public function user()
    { 
        return $this->belongsTo(User::class); 
    }


    public function lignes()
    { 
        return $this->hasMany(VenteLigne::class);
    }

}
