<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mouvement extends Model
{
    protected $fillable = [
        'article_id','employe_id','type','quantite','date',
        'magasin_id','boutique_id','destination_boutique_id',
        'user_id','notes',
    ];

    protected $casts = [
        'date' => 'datetime',
        'quantite' => 'integer',
    ];
    use HasFactory;
    protected static function booted()
    {
        static::creating(function ($m) {
            $u = auth()->user();
            if ($u && $u->role === 'comptable') {
                abort(403, 'Les comptables ne peuvent pas créer des mouvements.');
            }
        });

        static::updating(function ($m) {
            $u = auth()->user();
            if ($u && $u->role === 'comptable') {
                abort(403, 'Les comptables ne peuvent pas modifier des mouvements.');
            }
        });

        static::deleting(function ($m) {
            $u = auth()->user();
            if ($u && $u->role === 'comptable') {
                abort(403, 'Les comptables ne peuvent pas supprimer des mouvements.');
            }
        });
    }


    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function magasin(): BelongsTo
    { 
        return $this->belongsTo(Magasin::class); 
    }
    public function boutique():BelongsTo
    { 
        return $this->belongsTo(Boutique::class);
    }
    public function destinationBoutique(): BelongsTo 
    { 
        return $this->belongsTo(Boutique::class, 'destination_boutique_id'); 
    }
    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

}
