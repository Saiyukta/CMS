<?php

namespace App\Policy;

use Authorization\IdentityInterface;
use Cake\ORM\Table;

class UsersTablePolicy
{
    public function canIndex(
        IdentityInterface $user,
        Table $table
    ): bool {
        return $user
            ->getOriginalData()
            ->role === 'Admin';
    }
}
