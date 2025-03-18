<?php

namespace App\Core\Attributes;

use \Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class RouteGroup
{
    public function __construct(
        public string $prefix,
    ) {}
}

