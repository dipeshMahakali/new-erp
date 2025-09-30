<?php

namespace App\Repositories;

use App\Models\Element;

class ElementRepository extends BaseRepository
{
    public function __construct(Element $element)
    {
        parent::__construct($element);
    }
}
