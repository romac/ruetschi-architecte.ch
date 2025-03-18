<?php

declare(strict_types=1);

namespace App\Core\Discovery\Filter;

use App\Core\Discovery\ClassFilterInterface;
use ReflectionClass;

/**
 * Filter for classes that extend a specific parent class
 */
class ExtendsFilter implements ClassFilterInterface
{
    private string $parentClass;

    public function __construct(string $parentClass)
    {
        $this->parentClass = $parentClass;
    }

    public function matches(string $className): bool
    {
        try {
            if (!class_exists($className)) {
                return false;
            }

            $reflection = new ReflectionClass($className);
            return $reflection->isSubclassOf($this->parentClass);
        } catch (\Throwable $e) {
            return false;
        }
    }
}

