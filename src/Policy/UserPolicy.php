<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\User;
use Authorization\IdentityInterface;

class UserPolicy
{
    public function canIndex(
        IdentityInterface $user
    ): bool {
        return $user
            ->getOriginalData()
            ->role === 'Admin';
    }

    public function canAdd(IdentityInterface $user, User $resource)
    {
        $role = $user->getOriginalData()->role;

        if ($role === 'Admin') {
            return true;
        }
    }

    public function canEdit(IdentityInterface $user, User $resource)
    {
        $current = $user->getOriginalData();

        if ($current->role === 'Admin') {
            return true;
        }

        return $current->id === $resource->id;
    }

    public function canDelete(IdentityInterface $user, User $resource)
    {
        return $user
           ->getOriginalData()
           ->role === 'Admin';
    }

    public function canView(IdentityInterface $user, User $resource)
    {
        $current = $user->getOriginalData();

        if ($current->role === 'Admin') {
            return true;
        }

        return $current->id === $resource->id;
    }
}
