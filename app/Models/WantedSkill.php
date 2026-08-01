<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OfferedSkill;
use App\Models\Exchange;

class WantedSkill extends Model
{
    protected $fillable = ['user_id', 'skill_id'];

    protected static function booted()
    {
        // Se déclenche automatiquement juste après l'insertion en base de données
        static::created(function ($wantedSkill) {
            
            // 1. Recherche des utilisateurs qui proposent EXACTEMENT cette compétence
            $matchingOffers = OfferedSkill::where('skill_id', $wantedSkill->skill_id)
                ->where('user_id', '!=', $wantedSkill->user_id) // Évite de se matcher soi-même
                ->get();

            foreach ($matchingOffers as $offer) {
                // 2. Vérifie si une mise en relation n'existe pas déjà entre ces deux profils
                $exists = Exchange::where('requester_id', $wantedSkill->user_id)
                    ->where('provider_id', $offer->user_id)
                    ->where('offered_skill_id', $offer->id)
                    ->exists();

                // 3. Création automatique de l'échange si aucun doublon
                if (!$exists) {
                    Exchange::create([
                        'requester_id'     => $wantedSkill->user_id,
                        'provider_id'      => $offer->user_id,
                        'offered_skill_id' => $offer->id,
                        'status'           => 'pending',
                        'date_exchange'    => null
                    ]);
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }
}
