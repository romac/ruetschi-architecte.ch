<?php

declare(strict_types=1);

namespace App\Core\Discovery\Filter;

use App\Core\Discovery\ClassFilterInterface;
use ReflectionClass;

/**
 * Filter that excludes abstract classes
 */
class NonAbstractFilter implements ClassFilterInterface
{
    public function matches(string $className): bool
    {
        try {
            if (!class_exists($className)) {
                return false;
            }

            $reflection = new ReflectionClass($className);
            return !$reflection->isAbstract();
        } catch (\Throwable $e) {
            return false;
        }
    }
}

