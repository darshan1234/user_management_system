<?php

namespace App\Services;

use App\BO\UserBO;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserViewService
{
    protected $bo;
    protected $cacheKey = 'users_view';

    public function __construct(UserBO $bo)
    {
        $this->bo = $bo;
    }

    /**
     * Get all users (with caching)
     */
    public function getAllUsers()
    {
        return Cache::remember($this->cacheKey, 3600, fn() => $this->bo->getAllUsers());
    }

    /**
     * Get a single user by ID (with caching)
     */
    public function getUserById(int $id)
    {
        return Cache::remember("user_view_{$id}", 3600, fn() => $this->bo->getUserById($id));
    }

    /**
     * Create a user (invalidate cache)
     */
    public function createUser(array $data)
    {
        $user = $this->bo->createUser($data);
        Cache::forget($this->cacheKey);
        return $user;
    }

    /**
     * Update a user (invalidate cache)
     */
    public function updateUser(int $id, array $data)
    {
        $user = $this->bo->updateUser($id, $data);
        Cache::forget($this->cacheKey);
        Cache::forget("user_view_{$id}");
        return $user;
    }

    public function deleteUser($id)
    {
        $deleted = $this->bo->deleteUser($id);

        if (!$deleted) {
            throw new ModelNotFoundException("User with ID {$id} not found.");
        }

        Cache::forget('users_view');
        Cache::forget("user_view_{$id}");

        return true;
    }
}
