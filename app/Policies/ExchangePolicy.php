<?php

namespace App\Policies;

use App\Models\Exchange;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExchangePolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut voir l'échange.
     * Seuls le demandeur et l'offreur le peuvent.
     */
    public function view(User $user, Exchange $exchange): bool
    {
        return $user->id === $exchange->requester_id || $user->id === $exchange->provider_id;
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour le statut (accepter/refuser/clôturer).
     * Seuls les participants directs à l'interaction le peuvent.
     */
    public function update(User $user, Exchange $exchange): bool
    {
        return $user->id === $exchange->requester_id || $user->id === $exchange->provider_id;
    }
}
