<?php

declare(strict_types=1);

namespace App\Core\Discovery\Filter;

use App\Core\Discovery\ClassFilterInterface;
use ReflectionClass;

/**
 * Filter for classes that implement a specific interface
 */
class ImplementsFilter implements ClassFilterInterface
{
    private string $interface;

    public function __construct(string $interface)
    {
        $this->interface = $interface;
    }

    public function matches(string $className): bool
    {
        try {
            if (!class_exists($className)) {
                return false;
            }

            $reflection = new ReflectionClass($className);
            return $reflection->implementsInterface($this->interface);
        } catch (\Throwable $e) {
            return false;
        }
    }
}

