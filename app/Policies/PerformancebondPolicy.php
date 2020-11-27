<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Performancebond;
use Illuminate\Auth\Access\HandlesAuthorization;

class PerformancebondPolicy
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
        return $user->permissions()->contains('performancebonds.view');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Performancebond  $performancebond
     * @return mixed
     */
    public function view(User $user, Performancebond $performancebond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('performancebonds.view');
        }

        return $user->permissions()->contains('performancebonds.view') && $user->id == $performancebond->created_by;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->permissions()->contains('performancebonds.store');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Performancebond  $performancebond
     * @return mixed
     */
    public function update(User $user, Performancebond $performancebond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('performancebonds.update');
        }

        return $user->permissions()->contains('performancebonds.update') && $user->id == $performancebond->created_by;
    }

    public function upload(User $user, Performancebond $performancebond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('performancebonds.upload');
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Performancebond  $performancebond
     * @return mixed
     */
    public function delete(User $user, Performancebond $performancebond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('performancebonds.destroy');
        }

        return $user->permissions()->contains('performancebonds.destroy') && $user->id == $performancebond->created_by;
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Performancebond  $performancebond
     * @return mixed
     */
    public function restore(User $user, Performancebond $performancebond)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Performancebond  $performancebond
     * @return mixed
     */
    public function forceDelete(User $user, Performancebond $performancebond)
    {
        //
    }
}
