<nav class="tabs" aria-label="{{ __('Settings sections') }}">
@foreach ($block->getTabs() as $tab)
    <div class="tabs__group">
        <span class="tabs__title">{{ $tab->label }}</span>
        <ul>
        @foreach ($tab->sections as $section)
            <li>
                <a href="{{ route('admin.config.edit', $section->id) }}" class="tabs__link{{ $block->isCurrent($section) ? ' is-current' : '' }}" @if ($block->isCurrent($section)) aria-current="page" @endif>{{ $section->label }}</a>
            </li>
        @endforeach
        </ul>
    </div>
@endforeach
</nav>
