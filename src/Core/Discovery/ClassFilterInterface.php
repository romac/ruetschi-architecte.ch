<?php

declare(strict_types=1);

namespace App\Core\Discovery;

/**
 * Interface for class filters used with Discovery
 */
interface ClassFilterInterface
{
    /**
     * Check if the given class name matches this filter
     *
     * @param string $className Fully qualified class name
     * @return bool True if the class matches
     */
    public function matches(string $className): bool;
}
