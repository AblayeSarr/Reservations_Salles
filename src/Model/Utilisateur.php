<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    public const ROLE_RESPONSABLE = 'responsable';
    public const ROLE_ADMINISTRATEUR = 'administrateur';

    protected $table = 'utilisateurs';

    // Le rôle et le mot de passe sont volontairement exclus de l'assignation de masse.
    protected $fillable = ['nom', 'email'];

    protected $hidden = ['mot_de_passe'];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function estAdministrateur(): bool
    {
        return $this->role === self::ROLE_ADMINISTRATEUR;
    }

    public function estActif(): bool
    {
        return (bool) ($this->actif ?? true);
    }
}
