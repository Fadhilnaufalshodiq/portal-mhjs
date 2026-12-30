<?php

namespace App\Policies;

use App\Models\Carousel;

class CarouselPolicy extends OwnerOrAdminPolicy
{
    protected string $ownerColumn = 'author_id';
}