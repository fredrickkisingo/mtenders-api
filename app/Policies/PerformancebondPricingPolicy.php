<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PerformancebondPricing;
use Illuminate\Auth\Access\HandlesAuthorization;

class PerformancebondPricingPolicy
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
        return $user->permissions()->contains('performancebond_pricing.view');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\PerformancebondPricing  $performancebondPricing
     * @return mixed
     */
    public function view(User $user, PerformancebondPricing $performancebondPricing)
    {
        return $user->permissions()->contains('performancebond_pricing.view');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->permissions()->contains('performancebond_pricing.store');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\PerformancebondPricing  $performancebondPricing
     * @return mixed
     */
    public function update(User $user, PerformancebondPricing $performancebondPricing)
    {
        return $user->permissions()->contains('performancebond_pricing.update');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\PerformancebondPricing  $performancebondPricing
     * @return mixed
     */
    public function delete(User $user, PerformancebondPricing $performancebondPricing)
    {
        return $user->permissions()->contains('performancebond_pricing.destroy');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\PerformancebondPricing  $performancebondPricing
     * @return mixed
     */
    public function restore(User $user, PerformancebondPricing $performancebondPricing)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\PerformancebondPricing  $performancebondPricing
     * @return mixed
     */
    public function forceDelete(User $user, PerformancebondPricing $performancebondPricing)
    {
        //
    }
}
