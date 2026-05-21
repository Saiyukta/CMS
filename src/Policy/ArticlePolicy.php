<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Article;
use Authorization\IdentityInterface;

class ArticlePolicy
{
    public function canAdd(IdentityInterface $user, Article $article)
    {
        return true;
    }

    public function canView(?IdentityInterface $user, Article $article)
    {
        return true;
    }

    public function canEdit(IdentityInterface $user, Article $article)
    {
        $role = $user->getOriginalData()->role;

        if ($role === 'Admin') {
            return true;
        }

        if ($role === 'Publisher') {
            return true;
        }

        if ($role === 'Editor') {
            return true;
        }

        return $article->user_id ===
            $user->getOriginalData()->id;
    }

    public function canDelete(IdentityInterface $user, Article $article)
    {
        $role = $user->getOriginalData()->role;

        return in_array($role, ['Admin', 'Publisher'])
            || $article->user_id ===
            $user->getOriginalData()->id;
    }

    protected function isAuthor(
        IdentityInterface $user,
        Article $article
    ): bool {
        return $article->user_id ===
            $user->getOriginalData()->id;
    }
}
