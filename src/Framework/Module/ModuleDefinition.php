<?php

declare(strict_types=1);

namespace Cosmos\Framework\Module;

/**
 * Immutable description of a module read from its module.json.
 */
final readonly class ModuleDefinition
{
    /**
     * @param  list<string>  $sequence  modules that must be loaded before this one
     * @param  list<string>  $providers  extra service providers registered by the module
     */
    public function __construct(
        public string $name,
        public string $vendor,
        public string $module,
        public string $namespace,
        public string $path,
        public string $version,
        public string $description,
        public array $sequence = [],
        public array $providers = [],
    ) {}

    public static function fromManifest(string $manifestFile): self
    {
        $raw = json_decode((string) file_get_contents($manifestFile), true, 512, JSON_THROW_ON_ERROR);
        $path = dirname($manifestFile);
        $module = basename($path);
        $vendor = basename(dirname($path));
        $name = $raw['name'] ?? $vendor.'_'.$module;

        if ($name !== $vendor.'_'.$module) {
            throw new ModuleException(sprintf(
                'Module "%s" is declared in %s; expected directory name %s.', $name, $path, str_replace('_', '/', $name)
            ));
        }

        return new self(
            name: $name,
            vendor: $vendor,
            module: $module,
            namespace: trim($raw['namespace'] ?? $vendor.'\\'.$module, '\\'),
            path: $path,
            version: (string) ($raw['version'] ?? '1.0.0'),
            description: (string) ($raw['description'] ?? ''),
            sequence: array_values($raw['sequence'] ?? []),
            providers: array_values($raw['providers'] ?? []),
        );
    }

    public function path(string $relative = ''): string
    {
        return $relative === '' ? $this->path : $this->path.DIRECTORY_SEPARATOR.ltrim($relative, '/');
    }

    public function etcFile(string $file): string
    {
        return $this->path('etc/'.$file);
    }
}
