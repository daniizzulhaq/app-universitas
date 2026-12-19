<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PagePolicy extends ContentPolicy
{
    /** Halaman inti situs hanya boleh dihapus administrator. */
    public function delete(User $user, Model $model): bool
    {
        return $user->isAdmin();
    }
}
