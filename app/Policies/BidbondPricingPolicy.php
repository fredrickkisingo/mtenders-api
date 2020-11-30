<?php

namespace App\Policies;

use App\Models\BidbondPricing;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BidbondPricingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->permissions()->contains('bidbond_pricing.view');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondPricing  $bidbondPricing
     * @return mixed
     */
    public function view(User $user, BidbondPricing $bidbondPricing)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->permissions()->contains('bidbond_pricing.store');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondPricing  $bidbondPricing
     * @return mixed
     */
    public function update(User $user, BidbondPricing $bidbondPricing)
    {
        return $user->permissions()->contains('bidbond_pricing.update');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondPricing  $bidbondPricing
     * @return mixed
     */
    public function delete(User $user, BidbondPricing $bidbondPricing)
    {
        return $user->permissions()->contains('bidbond_pricing.destroy');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondPricing  $bidbondPricing
     * @return mixed
     */
    public function restore(User $user, BidbondPricing $bidbondPricing)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondPricing  $bidbondPricing
     * @return mixed
     */
    public function forceDelete(User $user, BidbondPricing $bidbondPricing)
    {
        //
    }
}
