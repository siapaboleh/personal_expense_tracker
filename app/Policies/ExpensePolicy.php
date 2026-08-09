<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function view(User $user, Expense $expense): bool
    {
        return $user->isAdmin() || $user->id === $expense->user_id; //[cite: 2]
    }

    public function update(User $user, Expense $expense): bool
    {
        return $user->id === $expense->user_id; //[cite: 2]
    }

    public function delete(User $user, Expense $expense): bool
    {
        return $user->id === $expense->user_id; //[cite: 2]
    }
}
