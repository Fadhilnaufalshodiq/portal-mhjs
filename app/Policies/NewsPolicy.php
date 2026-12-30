<?php

namespace App\Policies;

use App\Models\News;

class NewsPolicy extends OwnerOrAdminPolicy
{
    protected string $ownerColumn = 'author_id';
}