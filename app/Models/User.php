<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\NewAccessToken;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens {
        createToken as sanctumCreateToken;
    }

    use HasFactory, Notifiable;

    protected $fillable = [
        'nome',
        'email',
        'documento',
        'endereco',
        'telefone',
        'password',
        'role',
        'active',
        'password_reset_code',
        'password_reset_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'active' => 'boolean',
        'password_reset_expires_at' => 'datetime',
    ];

    public function chamadosGerados(): HasMany
    {
        return $this->hasMany(Chamado::class, 'gerador_id');
    }

    public function chamadosAceitos(): HasMany
    {
        return $this->hasMany(Chamado::class, 'catador_id');
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(Historico::class);
    }

    public function avaliacoesRecebidas(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'catador_id');
    }

    public function avaliacoesFeitas(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'gerador_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGerador(): bool
    {
        return $this->role === 'gerador';
    }

    public function isCatador(): bool
    {
        return $this->role === 'catador';
    }

    public function createToken(string $name, array $abilities = ['*']): NewAccessToken
    {
        return $this->sanctumCreateToken($name, $abilities);
    }

    public function setPasswordAttribute(?string $value): void
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }
}
