<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function getModelClass(): string
    {
        return User::class;
    }
}
