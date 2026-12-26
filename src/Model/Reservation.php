<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    public const STATUT_CONFIRMEE = 'confirmée';
    public const STATUT_ANNULEE = 'annulée';

    protected $table = 'reservations';

    protected $fillable = [
        'salle_id',
        'utilisateur_id',
        'responsable',
        'email',
        'motif',
        'date_debut',
        'date_fin',
        'statut',
    ];

    protected $casts = [
        'salle_id' => 'integer',
        'utilisateur_id' => 'integer',
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    /** Vrai pour l'auteur de la réservation et pour les administrateurs. */
    public function estGerablePar(?Utilisateur $utilisateur): bool
    {
        if ($utilisateur === null) {
            return false;
        }

        if ($utilisateur->estAdministrateur()) {
            return true;
        }

        if ($this->utilisateur_id !== null) {
            return (int) $this->utilisateur_id === (int) $utilisateur->id;
        }

        // Compatibilité avec les anciennes réservations sans propriétaire.
        return mb_strtolower((string) $this->email) === mb_strtolower((string) $utilisateur->email);
    }

    /**
     * Efface le nom et l'email avant affichage, sauf pour qui gère la réservation.
     * Réservé à l'affichage : l'objet ne doit pas être enregistré ensuite.
     */
    public function masquerCoordonneesPour(?Utilisateur $utilisateur): static
    {
        if (!$this->estGerablePar($utilisateur)) {
            $this->responsable = null;
            $this->email = null;
        }

        return $this;
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class);
    }
}
