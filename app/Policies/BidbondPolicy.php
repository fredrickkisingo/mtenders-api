<?php

namespace App\Policies;

use App\Models\Bidbond;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BidbondPolicy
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
        return $user->permissions()->contains('bidbonds.view');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Bidbond  $bidbond
     * @return mixed
     */
    public function view(User $user, Bidbond $bidbond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('bidbonds.view');
        }

        return $user->permissions()->contains('bidbonds.view') && $user->id == $bidbond->created_by;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->permissions()->contains('bidbonds.store');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Bidbond  $bidbond
     * @return mixed
     */
    public function update(User $user, Bidbond $bidbond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('bidbonds.update');
        }

        return $user->permissions()->contains('bidbonds.update') && $user->id == $bidbond->created_by;
    }

    public function upload(User $user, Bidbond $bidbond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('bidbonds.upload');
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Bidbond  $bidbond
     * @return mixed
     */
    public function delete(User $user, Bidbond $bidbond)
    {
        if($user->is_admin) {
            return $user->permissions()->contains('bidbonds.destroy');
        }

        return $user->permissions()->contains('bidbonds.destroy') && $user->id == $bidbond->created_by;
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Bidbond  $bidbond
     * @return mixed
     */
    public function restore(User $user, Bidbond $bidbond)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Bidbond  $bidbond
     * @return mixed
     */
    public function forceDelete(User $user, Bidbond $bidbond)
    {
        //
    }
}
