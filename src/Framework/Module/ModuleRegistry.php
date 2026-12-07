<?php

declare(strict_types=1);

namespace Cosmos\Framework\Module;

/**
 * Knows every module on disk and which of them are enabled, in load order.
 */
final class ModuleRegistry
{
    /** @var array<string, ModuleDefinition>|null */
    private ?array $all = null;

    /** @var array<string, ModuleDefinition>|null */
    private ?array $enabled = null;

    public function __construct(
        private readonly string $modulesPath,
        private readonly ModuleState $state,
        private readonly DependencySorter $sorter = new DependencySorter,
    ) {}

    /** @return array<string, ModuleDefinition> every module found on disk, in load order */
    public function all(): array
    {
        if ($this->all === null) {
            $found = [];
            foreach (glob($this->modulesPath.'/*/*/module.json') ?: [] as $manifest) {
                $definition = ModuleDefinition::fromManifest($manifest);
                $found[$definition->name] = $definition;
            }
            // Lenient: a broken module must not prevent the CLI from listing/fixing it.
            $this->all = $this->sorter->sort($found, strict: false);
        }

        return $this->all;
    }

    /** @return array<string, ModuleDefinition> enabled modules, dependencies first */
    public function enabled(): array
    {
        if ($this->enabled === null) {
            $enabled = array_filter($this->all(), fn (ModuleDefinition $m) => $this->state->isEnabled($m->name));
            $this->enabled = $this->sorter->sort($enabled);
        }

        return $this->enabled;
    }

    public function has(string $name): bool
    {
        return isset($this->all()[$name]);
    }

    public function isEnabled(string $name): bool
    {
        return isset($this->enabled()[$name]);
    }

    public function get(string $name): ModuleDefinition
    {
        return $this->all()[$name] ?? throw new ModuleException(sprintf('Unknown module "%s".', $name));
    }

    /**
     * Modules (enabled or not) that list $name in their sequence.
     *
     * @return list<string>
     */
    public function dependentsOf(string $name): array
    {
        $dependents = [];
        foreach ($this->all() as $module) {
            if (in_array($name, $module->sequence, true)) {
                $dependents[] = $module->name;
            }
        }

        return $dependents;
    }

    /**
     * Loads etc/<file> of every enabled module that has it.
     *
     * @return array<string, array> keyed by module name, in load order
     */
    public function collect(string $file): array
    {
        $result = [];
        foreach ($this->enabled() as $module) {
            $path = $module->etcFile($file);
            if (is_file($path)) {
                $result[$module->name] = (array) require $path;
            }
        }

        return $result;
    }

    public function state(): ModuleState
    {
        return $this->state;
    }

    public function reset(): void
    {
        $this->all = $this->enabled = null;
    }
}
