<?php

declare(strict_types=1);

namespace Cosmos\Backend\UI\Grid;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Describes a listing for the Grid block. Grids are read models: they query
 * persistence directly, while changes go through application services.
 *
 * Use in layout XML:
 *   <block class="Cosmos\Backend\UI\Block\Widget\Grid" name="users.grid" template="Cosmos_Backend::widget/grid">
 *       <arguments><argument name="grid" type="object">Vendor\Module\UI\Grid\ThingGrid</argument></arguments>
 *   </block>
 */
abstract class GridDefinition
{
    abstract public function query(): Builder;

    /** @return list<Column> */
    abstract public function columns(): array;

    /** Columns searched by the keyword box. @return list<string> */
    public function searchable(): array
    {
        return [];
    }

    /** @return array{0: string, 1: 'asc'|'desc'} */
    public function defaultSort(): array
    {
        return ['id', 'desc'];
    }

    public function perPage(): int
    {
        return 20;
    }

    /** URL opened when a row is clicked. */
    public function rowUrl(Model $row): ?string
    {
        return null;
    }

    /** @return list<array{label: string, url: string}> */
    public function rowActions(Model $row): array
    {
        return [];
    }

    public function emptyText(): string
    {
        return __('No records match the current filters.');
    }
}
