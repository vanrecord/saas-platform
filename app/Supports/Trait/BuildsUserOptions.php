<?php

namespace App\Supports\Trait;

use App\Models\UserTenant;
use Illuminate\Support\Collection;

trait BuildsUserOptions
{
    /**
     * Users who can be selected as payer or payee, labelled "User Name (Role name)".
     * Super admin, admin and developer accounts are excluded.
     */
    private function userOptions(): Collection
    {
        return UserTenant::query()
            ->with(['profile', 'roles'])
            ->where(function ($query) {
                $query->where('is_super_admin', false)
                    ->orWhereNull('is_super_admin');
            })
            ->where(function ($query) {
                $query->whereNotIn('level_access', [UserTenant::SUPER_ADMIN, UserTenant::ADMIN, UserTenant::USER_DEV])
                    ->orWhereNull('level_access');
            })
            ->get()
            ->map(function ($user) {
                $name = $user->profile?->full_name ?: ($user->name ?: ($user->username ?: $user->email));
                $roles = $user->roles->pluck('name')->implode(', ');

                return [
                    'value' => $user->id,
                    'text' => $roles !== '' ? "{$name} ({$roles})" : $name,
                ];
            })
            ->sortBy('text', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}
