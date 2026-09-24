<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null;
    }
    public function viewAny(User $user): bool
    {
        return true;
    }
    public function view(User $user, Lead $lead): bool
    {
        return !is_null($lead->user_id) && $user->id === $lead->user_id;
    }
    public function create(User $user): bool
    {
        return true;
    }
    public function update(User $user, Lead $lead): bool
    {
        return !is_null($lead->user_id) && $user->id === $lead->user_id;
    }
    public function delete(User $user, Lead $lead): bool
    {
        return !is_null($lead->user_id) && $user->id === $lead->user_id;
    }
}
