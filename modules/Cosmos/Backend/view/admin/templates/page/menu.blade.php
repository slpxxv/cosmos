{{-- Sidebar: level-1 items; items with children open a flyout panel with grouped links. --}}
<ul class="nav" role="menubar">
@foreach ($block->getItems() as $item)
    <li class="nav__item{{ $item->active ? ' is-active' : '' }}" role="none">
        @if ($item->hasChildren())
            <button type="button" class="nav__link" role="menuitem" aria-haspopup="true" aria-expanded="false" aria-controls="flyout-{{ $loop->index }}" data-flyout="flyout-{{ $loop->index }}">
                <svg class="nav__icon" aria-hidden="true"><use href="#i-{{ $item->icon ?? 'box' }}"/></svg>
                <span class="nav__label">{{ $item->title }}</span>
            </button>
            <div class="flyout" id="flyout-{{ $loop->index }}" hidden>
                <div class="flyout__head">
                    <span class="flyout__title">{{ $item->title }}</span>
                    <button type="button" class="flyout__close" data-flyout-close aria-label="{{ __('Close') }}">
                        <svg aria-hidden="true"><use href="#i-close"/></svg>
                    </button>
                </div>
                <div class="flyout__groups">
                @foreach ($block->getGroups($item) as $group)
                    <div class="flyout__group">
                        @if ($group['title'])
                            <span class="flyout__group-title">{{ $group['title'] }}</span>
                        @endif
                        <ul>
                        @foreach ($group['items'] as $link)
                            <li><a class="flyout__link{{ $link->active ? ' is-active' : '' }}" href="{{ $link->url() }}">{{ $link->title }}</a></li>
                        @endforeach
                        </ul>
                    </div>
                @endforeach
                </div>
            </div>
        @else
            <a class="nav__link" role="menuitem" href="{{ $item->url() }}" @if ($item->active) aria-current="page" @endif>
                <svg class="nav__icon" aria-hidden="true"><use href="#i-{{ $item->icon ?? 'box' }}"/></svg>
                <span class="nav__label">{{ $item->title }}</span>
            </a>
        @endif
    </li>
@endforeach
</ul>
