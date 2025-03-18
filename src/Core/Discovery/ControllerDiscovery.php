<?php

declare(strict_types=1);

namespace App\Core\Discovery;

use App\Core\Controller;
use App\Core\Discovery\Filter\ExtendsFilter;
use App\Core\Discovery\Filter\NonAbstractFilter;

/**
 * Specialized discovery for Controller classes
 */
class ControllerDiscovery
{
    private Discovery $discovery;

    /**
     * @param string $srcPath The source directory to scan
     * @param string|null $cacheFilePath Path to cache file (null for default location)
     */
    public function __construct(string $srcPath, ?string $cacheFilePath = null)
    {
        // Create a discovery instance with appropriate filters for controllers
        $this->discovery = new Discovery(
            $srcPath,
            [
                new ExtendsFilter(Controller::class),
                new NonAbstractFilter()
            ],
            $cacheFilePath,
            'controllers'
        );
    }

    /**
    * Discovers controller classes
    *
    * @param bool $useFileCache Whether to use file caching
    * @return array<string> Array of controller class names
    */
    public function discover(bool $useFileCache = true): array
    {
        return $this->discovery->discover($useFileCache);
    }

    /**
    * Returns controller reflection classes
    *
    * @param bool $useFileCache Whether to use file caching
    * @return array<\ReflectionClass> Array of controller reflections
    */
    public function getControllerReflections(bool $useFileCache = true): array
    {
        return $this->discovery->getReflections($useFileCache);
    }

    /**
    * Rebuilds the controller cache
    *
    * @return array<string> Array of controller class names
    */
    public function rebuildCache(): array
    {
        return $this->discovery->rebuildCache();
    }

    /**
    * Clears the controller cache
    *
    * @param bool $removeFile Whether to also delete the cache file
    * @return self
    */
    public function clearCache(bool $removeFile = true): self
    {
        $this->discovery->clearCache($removeFile);
        return $this;
    }

    /**
    * Gets the underlying discovery instance for advanced operations
    *
    * @return Discovery The discovery instance
    */
    public function getDiscovery(): Discovery
    {
        return $this->discovery;
    }
}
