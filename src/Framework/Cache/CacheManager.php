<?php

declare(strict_types=1);

namespace Cosmos\Framework\Cache;

use Closure;
use Cosmos\Framework\Module\ModuleRegistry;
use Illuminate\Contracts\Cache\Repository;
use InvalidArgumentException;

/**
 * Typed application caches that can be enabled, disabled and flushed one by one.
 *
 * Every type keeps a generation number in the cache store; flushing bumps the
 * generation so old entries are never read again. That works with any driver,
 * including those without tag support.
 *
 * Types come from the framework and from modules' etc/cache.php:
 *   return ['catalog' => ['label' => 'Catalog', 'description' => '...']];
 */
final class CacheManager
{
    private const array CORE_TYPES = [
        'config' => ['label' => 'Configuration', 'description' => 'Merged system settings and module defaults.'],
        'layout' => ['label' => 'Layouts', 'description' => 'Merged layout XML per handle and theme.'],
        'structure' => ['label' => 'Module declarations', 'description' => 'Menus, ACL resources and settings structure collected from modules.'],
    ];

    /** @var array<string, CacheType>|null */
    private ?array $types = null;

    /** @var array<string, array{enabled: bool, invalidated: bool}>|null */
    private ?array $state = null;

    /** @var array<string, int> */
    private array $generations = [];

    public function __construct(
        private readonly Repository $store,
        private readonly ModuleRegistry $modules,
        private readonly string $stateFile,
    ) {}

    /** @return array<string, CacheType> */
    public function types(): array
    {
        if ($this->types === null) {
            $this->types = [];
            $declared = [self::CORE_TYPES, ...array_values($this->modules->collect('cache.php'))];
            foreach ($declared as $group) {
                foreach ($group as $code => $type) {
                    $this->types[$code] = new CacheType($code, $type['label'] ?? $code, $type['description'] ?? '');
                }
            }
        }

        return $this->types;
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public function remember(string $type, string $key, Closure $callback): mixed
    {
        if (! $this->isEnabled($type)) {
            return $callback();
        }

        return $this->store->rememberForever($this->key($type, $key), $callback);
    }

    public function forget(string $type, string $key): void
    {
        $this->store->forget($this->key($type, $key));
    }

    public function flush(string ...$types): void
    {
        foreach ($types ?: array_keys($this->types()) as $type) {
            $this->assertType($type);
            $this->generations[$type] = $this->generation($type) + 1;
            $this->store->forever($this->generationKey($type), $this->generations[$type]);
            $this->writeState($type, invalidated: false);
        }
    }

    /** Marks a type as stale; administrators see it highlighted until it is flushed. */
    public function invalidate(string $type): void
    {
        $this->writeState($type, invalidated: true);
    }

    public function isEnabled(string $type): bool
    {
        return $this->state()[$type]['enabled'] ?? true;
    }

    public function isInvalidated(string $type): bool
    {
        return $this->state()[$type]['invalidated'] ?? false;
    }

    public function setEnabled(string $type, bool $enabled): void
    {
        $this->writeState($type, enabled: $enabled);
        if (! $enabled) {
            $this->flush($type);
        }
    }

    private function key(string $type, string $key): string
    {
        return sprintf('cosmos:%s:%d:%s', $type, $this->generation($type), $key);
    }

    private function generation(string $type): int
    {
        return $this->generations[$type] ??= (int) $this->store->get($this->generationKey($type), 1);
    }

    private function generationKey(string $type): string
    {
        return "cosmos:{$type}:generation";
    }

    private function assertType(string $type): void
    {
        if (! isset($this->types()[$type])) {
            throw new InvalidArgumentException(sprintf('Unknown cache type "%s".', $type));
        }
    }

    /** @return array<string, array{enabled: bool, invalidated: bool}> */
    private function state(): array
    {
        if ($this->state === null) {
            $this->state = is_file($this->stateFile)
                ? (array) json_decode((string) file_get_contents($this->stateFile), true)
                : [];
        }

        return $this->state;
    }

    private function writeState(string $type, ?bool $enabled = null, ?bool $invalidated = null): void
    {
        $this->assertType($type);
        $state = $this->state();
        $current = $state[$type] ?? ['enabled' => true, 'invalidated' => false];
        $state[$type] = [
            'enabled' => $enabled ?? $current['enabled'],
            'invalidated' => $invalidated ?? $current['invalidated'],
        ];

        if ($state === $this->state) {
            return;
        }

        $this->state = $state;
        if (! is_dir(dirname($this->stateFile))) {
            mkdir(dirname($this->stateFile), 0755, true);
        }
        file_put_contents($this->stateFile, json_encode($state, JSON_PRETTY_PRINT));
    }
}
