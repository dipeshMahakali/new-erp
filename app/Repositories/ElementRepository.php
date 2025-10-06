<?php

namespace App\Repositories;

use App\Models\Element;

class ElementRepository extends BaseRepository
{
    public function __construct(Element $element)
    {
        parent::__construct($element);
    }

    private function hasElementId(Element $element):bool
    {
        return $element->elementParameter()->exists();
    }

    public function canDelete(Element $element): bool
    {
        return $this->hasElementId($element);
    }
}
