<?php

namespace App\Core\Attributes;

use \Attribute;

use \App\Core\Method;

#[Attribute(Attribute::TARGET_METHOD)]
final readonly class Route
{
    public function __construct(
        public Method $method,
        public string $path,
    ) {}
}
