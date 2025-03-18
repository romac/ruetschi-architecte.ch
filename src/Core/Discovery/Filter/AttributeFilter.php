<?php

declare(strict_types=1);

namespace App\Core\Discovery\Filter;

use App\Core\Discovery\ClassFilterInterface;
use ReflectionClass;

/**
 * Filter for classes with a specific attribute
 */
class AttributeFilter implements ClassFilterInterface
{
    private string $attributeClass;

    public function __construct(string $attributeClass)
    {
        $this->attributeClass = $attributeClass;
    }

    public function matches(string $className): bool
    {
        try {
            if (!class_exists($className)) {
                return false;
            }

            $reflection = new ReflectionClass($className);
            return !empty($reflection->getAttributes($this->attributeClass));
        } catch (\Throwable $e) {
            return false;
        }
    }
}

