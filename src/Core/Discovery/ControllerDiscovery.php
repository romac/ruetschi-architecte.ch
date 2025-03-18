<?php

namespace App\Core\Discovery;

use \App\Core\Controller;
use \ReflectionClass;
use \ReflectionException;
use \RecursiveDirectoryIterator;
use \RecursiveIteratorIterator;
use \RegexIterator;
use \RecursiveRegexIterator;

/**
 * Discovers controller classes that extend \App\Core\Controller
 */
class ControllerDiscovery
{
    private string $srcPath;
    private ?array $cachedControllers = null;
    private string $cacheFilePath;

    /**
     * @param string $srcPath The source directory to scan for controllers
     * @param string|null $cacheFilePath Path to cache file (null for no file caching)
     */
    public function __construct(string $srcPath, ?string $cacheFilePath = null)
    {
        $this->srcPath = rtrim($srcPath, '/') . '/';
        $this->cacheFilePath = $cacheFilePath ?? sys_get_temp_dir() . '/controller_map.php';
    }

    /**
     * Discovers all controller classes
     *
     * @param bool $useFileCache Whether to use file caching
     * @return array<string> Array of fully qualified controller class names
     */
    public function discover(bool $useFileCache = true): array
    {
        // Return cached results if available
        if ($this->cachedControllers !== null) {
            return $this->cachedControllers;
        }

        // Try to load from file cache
        if ($useFileCache && $controllers = $this->loadFromCache()) {
            $this->cachedControllers = $controllers;
            return $controllers;
        }

        // Fall back to directory scanning
        $controllers = $this->discoverWithDirectoryScan();
        $this->cachedControllers = $controllers;

        // Save to cache
        $this->saveToCache($controllers);

        return $controllers;
    }

    /**
     * Discovers controller classes by scanning directories
     *
     * @return array<string> Array of controller classes
     */
    private function discoverWithDirectoryScan(): array
    {
        $controllers = [];

        if (!is_dir($this->srcPath)) {
            return $controllers;
        }

        $directory = new RecursiveDirectoryIterator($this->srcPath);
        $iterator = new RecursiveIteratorIterator($directory);
        $regex = new RegexIterator($iterator, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

        foreach ($regex as $file) {
            $filePath = $file[0];

            // Extract namespace and class from file content
            $content = file_get_contents($filePath);

            // Parse namespace
            if (preg_match('/namespace\s+([^;]+);/', $content, $namespaceMatches)) {
                $namespace = $namespaceMatches[1];

                // Parse class name
                if (preg_match('/class\s+(\w+)/', $content, $classMatches)) {
                    $className = $classMatches[1];
                    $fullyQualifiedClassName = "$namespace\\$className";

                    if ($this->isController($fullyQualifiedClassName)) {
                        $controllers[] = $fullyQualifiedClassName;
                    }
                }
            }
        }

        return $controllers;
    }

    /**
     * Checks if a class is a controller (extends App\Core\Controller and is not abstract)
     *
     * @param string $className Fully qualified class name
     * @return bool True if the class is a controller
     */
    private function isController(string $className): bool
    {
        try {
            if (!class_exists($className)) {
                return false;
            }

            $reflection = new ReflectionClass($className);
            return $reflection->isSubclassOf(Controller::class) && !$reflection->isAbstract();
        } catch (ReflectionException $e) {
            return false;
        }
    }

    /**
     * Returns an array of ReflectionClass instances for all discovered controllers
     *
     * @return array<ReflectionClass> Array of controller reflections
     */
    public function getControllerReflections(): array
    {
        $reflections = [];

        foreach ($this->discover() as $controllerClass) {
            try {
                $reflections[] = new ReflectionClass($controllerClass);
            } catch (ReflectionException $e) {
                // Skip classes that can't be reflected
                continue;
            }
        }

        return $reflections;
    }

    /**
     * Clears the controller cache
     *
     * @param bool $removeFile Whether to also delete the cache file
     * @return self
     */
    public function clearCache(bool $removeFile = true): self
    {
        $this->cachedControllers = null;

        if ($removeFile && file_exists($this->cacheFilePath)) {
            @unlink($this->cacheFilePath);
        }

        return $this;
    }

    /**
     * Force rebuilds and saves the controller cache
     *
     * @return array<string> The discovered controllers
     */
    public function rebuildCache(): array
    {
        $this->clearCache(true);

        $controllers = $this->discoverWithDirectoryScan();
        $this->saveToCache($controllers);
        $this->cachedControllers = $controllers;

        return $controllers;
    }

    /**
     * Saves the controller list to a cache file
     *
     * @param array<string> $controllers Controller classes
     * @return bool True if cache was successfully written
     */
    public function saveToCache(array $controllers): bool
    {
        $content = "<?php\n// Generated by ControllerDiscovery on " . date('Y-m-d H:i:s') . "\n";
        $content .= "return " . var_export($controllers, true) . ";\n";

        $dir = dirname($this->cacheFilePath);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                return false;
            }
        }

        return file_put_contents($this->cacheFilePath, $content) !== false;
    }

    /**
     * Loads controller list from cache file
     *
     * @return array<string>|null Controller classes or null if cache not available/valid
     */
    public function loadFromCache(): ?array
    {
        if (!file_exists($this->cacheFilePath)) {
            return null;
        }

        // Check if cache is stale
        if ($this->isCacheStale()) {
            return null;
        }

        try {
            $controllers = require $this->cacheFilePath;

            // Validate that we're loading the correct structure
            if (!is_array($controllers)) {
                return null;
            }

            // Verify that all cached controllers still exist and extend Controller
            foreach ($controllers as $key => $controller) {
                if (!$this->isController($controller)) {
                    // Cache is invalid, remove it
                    @unlink($this->cacheFilePath);
                    return null;
                }
            }

            return $controllers;
        } catch (\Throwable $e) {
            // Something went wrong, cache file is likely invalid
            @unlink($this->cacheFilePath);
            return null;
        }
    }

    /**
     * Checks if the cache file is stale based on file modification times
     *
     * @return bool True if cache is stale
     */
    private function isCacheStale(): bool
    {
        $cacheTime = filemtime($this->cacheFilePath);
        if ($cacheTime === false) {
            return true;
        }

        // Check if composer autoload is newer than cache
        $composerAutoload = 'vendor/autoload.php';
        if (file_exists($composerAutoload) && filemtime($composerAutoload) > $cacheTime) {
            return true;
        }

        // For more rigorous checking, we could scan source directories and check
        // if any PHP files are newer than the cache, but that might be expensive

        return false;
    }

    /**
     * Gets the path to the cache file
     *
     * @return string Cache file path
     */
    public function getCacheFilePath(): string
    {
        return $this->cacheFilePath;
    }

    /**
     * Sets a custom cache file path
     *
     * @param string $path Path to cache file
     * @return self
     */
    public function setCacheFilePath(string $path): self
    {
        $this->cacheFilePath = $path;
        return $this;
    }
}
