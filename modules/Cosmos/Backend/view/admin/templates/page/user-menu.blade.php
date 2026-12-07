@php($user = $block->getUser())
@if ($user)
<div class="user-menu" data-dropdown>
    <button type="button" class="user-menu__toggle" aria-haspopup="true" aria-expanded="false" data-dropdown-toggle>
        <span class="user-menu__avatar" aria-hidden="true">{{ $block->getInitials() }}</span>
        <span class="user-menu__name">{{ $user->name }}</span>
        <svg class="user-menu__caret" aria-hidden="true"><use href="#i-caret"/></svg>
    </button>
    <div class="dropdown" hidden data-dropdown-panel>
        <div class="dropdown__meta">
            <strong>{{ $user->name }}</strong>
            <span>{{ $user->email }}</span>
        </div>
        @child('user.menu.links')
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="dropdown__item">{{ __('Sign out') }}</button>
        </form>
    </div>
</div>
@endif
