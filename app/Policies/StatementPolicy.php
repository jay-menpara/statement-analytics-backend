<?php

namespace App\Policies;

use App\Models\Statement;
use App\Models\User;

class StatementPolicy
{
    /**
     * A user may only view their own statements.
     */
    public function view(User $user, Statement $statement): bool
    {
        return $user->id === $statement->user_id;
    }

    /**
     * A user may only update their own statements.
     */
    public function update(User $user, Statement $statement): bool
    {
        return $user->id === $statement->user_id;
    }

    /**
     * A user may only delete their own statements.
     */
    public function delete(User $user, Statement $statement): bool
    {
        return $user->id === $statement->user_id;
    }
}
