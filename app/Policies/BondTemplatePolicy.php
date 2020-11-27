<?php

namespace App\Policies;

use App\Models\BidbondTemplate;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BondTemplatePolicy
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
        return $user->permissions()->contains('bond_templates.view');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondTemplate  $bidbondTemplate
     * @return mixed
     */
    public function view(User $user, BidbondTemplate $bidbondTemplate)
    {
        return $user->permissions()->contains('bond_templates.view');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->permissions()->contains('bond_templates.store');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondTemplate  $bidbondTemplate
     * @return mixed
     */
    public function update(User $user, BidbondTemplate $bidbondTemplate)
    {
        return $user->permissions()->contains('bond_templates.update');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondTemplate  $bidbondTemplate
     * @return mixed
     */
    public function delete(User $user, BidbondTemplate $bidbondTemplate)
    {
        return $user->permissions()->contains('bond_templates.destroy');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondTemplate  $bidbondTemplate
     * @return mixed
     */
    public function restore(User $user, BidbondTemplate $bidbondTemplate)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\BidbondTemplate  $bidbondTemplate
     * @return mixed
     */
    public function forceDelete(User $user, BidbondTemplate $bidbondTemplate)
    {
        //
    }
}
