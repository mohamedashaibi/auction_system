<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any categories.
     */
    public function viewAny(User $user)
    {
        return true; // Anyone can view categories
    }

    /**
     * Determine whether the user can view the category.
     */
    public function view(User $user, Category $category)
    {
        return true; // Anyone can view individual categories
    }

    /**
     * Determine whether the user can create categories.
     */
    public function create(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can update the category.
     */
    public function update(User $user, Category $category)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can delete the category.
     */
    public function delete(User $user, Category $category)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }
}
