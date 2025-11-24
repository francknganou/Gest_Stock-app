<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
    {
        use HasApiTokens, HasFactory, Notifiable;

        /**
         * The attributes that are mass assignable.
         *
         * @var array<int, string>
         */
        protected $fillable = [
            'name',
            'email',
            'password',
            'role',
            'phone',
            'boutique_id',
            'must_change_password',
        ];

        /**
         * The attributes that should be hidden for serialization.
         *
         * @var array<int, string>
         */
        protected $hidden = [
            'password',
            'remember_token',
        ];

        /**
         * The attributes that should be cast.
         *
         * @var array<string, string>
         */
        protected $casts = [
            'email_verified_at' => 'datetime',
        ];

        public function employe()
        {
            return $this->hasOne(Employe::class);
        }

        public function isAdmin(): bool  
        { 
            return (string) $this->role === 'admin';
        }

        public function isEmploye(): bool
        {
            return (string) $this->role === 'employe';
        }

        public function boutiques()
        {
            return $this->hasMany(Boutique::class);
        }

        public function isComptable(): bool 
        {
            return (string) $this->role === 'comptable'; 
        }

        public function isComptableSecondaire()
        {
            return $this->role === 'comptable_secondaire';
        }

        protected $appends = ['avatar_url','role_label'];

        public function getAvatarUrlAttribute(): string
        {
            if ($this->avatar_path && Storage::disk('public')->exists($this->avatar_path)) {
                return Storage::disk('public')->url($this->avatar_path);
            }
            // Gravatar fallback si email, sinon un avatar neutre
            if ($this->email) {
                $hash = md5(strtolower(trim($this->email)));
                return "https://www.gravatar.com/avatar/{$hash}?s=80&d=identicon";
            }
            return asset('images/avatar-default.png');
        }

        public function getRoleLabelAttribute(): string
        {
            return ucfirst(str_replace('_', ' ', (string)$this->role));
        }
    }
