<?php

namespace App\Support;

use App\Http\Controllers\ApiTokenController;
use App\Models\Role;
use App\Models\User;

/**
 * Who may hand out which role to whom. Nobody gives a role that grants more
 * than they have themselves, only admins touch admins, and
 * only admins change their own roles.
 */
class RoleAssignment
{
    /** Whether the actor may give the role to somebody, or take it away. */
    public static function mayHandOut(User $actor, Role $role): bool
    {
        return $actor->hasRole('admin')
            || ($role->name !== 'admin'
                && collect($role->permissions ?? [])->every(fn (string $permission) => $actor->hasPermission($permission)));
    }

    /** Whether the actor may change the user at all. */
    public static function mayChange(User $actor, User $target): bool
    {
        if ($actor->hasRole('admin')) {
            return true;
        }

        if ($target->hasRole('admin')) {
            return false;
        }

        return collect(array_keys((array) config('permissions.list')))
            ->every(fn (string $permission) => ! $target->hasPermission($permission) || $actor->hasPermission($permission));
    }

    /** Whether the actor may give the role to the user, or take it from them. */
    public static function mayAssign(User $actor, Role $role, User $target): bool
    {
        return self::mayHandOut($actor, $role)
            && self::mayChange($actor, $target)
            && ($actor->hasRole('admin') || ! $actor->is($target));
    }

    /**
     * The permissions the actor may tick for a role.
     *
     * @return list<string>
     */
    public static function grantable(User $actor): array
    {
        return ApiTokenController::grantable($actor);
    }
}
