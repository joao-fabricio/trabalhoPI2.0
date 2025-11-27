<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $table = 'usuarios'; // <- TABELA CERTA

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'tipo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'senha'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */


        // Laravel usa este método para pegar a senha
    public function getAuthPassword()
    {
        return $this->senha;
    }
    public function candidato() {
        return $this->hasOne(Candidato::class, 'id_usuario');
    }
    
    public function empresa() {
        return $this->hasOne(Empresa::class, 'id_usuario');
    }
    
    public function prestador() {
        return $this->hasOne(Prestador::class, 'id_usuario');
    }
    
    public function admin() {
        return $this->hasOne(Admin::class, 'id_usuario');
    }
    
}
