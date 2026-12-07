<div class="login">
    <div class="login__brand">
        <svg viewBox="0 0 32 32" width="40" height="40" aria-hidden="true">
            <circle cx="16" cy="16" r="5.5" fill="currentColor"/>
            <ellipse cx="16" cy="16" rx="14" ry="6" fill="none" stroke="currentColor" stroke-width="1.6" transform="rotate(-28 16 16)"/>
            <circle cx="27.3" cy="9.6" r="1.9" fill="var(--accent)"/>
        </svg>
        <div>
            <span class="login__site">{{ $site_name }}</span>
            <span class="login__area">{{ __('Administration') }}</span>
        </div>
    </div>

    <form class="login__form" method="post" action="{{ route('admin.login.submit') }}" novalidate>
        @csrf
        <h1 class="login__title">{{ __('Sign in') }}</h1>

        @if ($errors->any())
            <div class="message message--error" role="alert"><span class="message__text">{{ $errors->first() }}</span></div>
        @endif

        <label class="field">
            <span class="field__label">{{ __('Email') }}</span>
            <input class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </label>
        <label class="field">
            <span class="field__label">{{ __('Password') }}</span>
            <input class="input" type="password" name="password" autocomplete="current-password" required>
        </label>
        <div class="login__row">
            <label class="check"><input type="checkbox" name="remember" value="1"> <span>{{ __('Keep me signed in') }}</span></label>
            <button type="submit" class="btn btn--primary">{{ __('Sign in') }}</button>
        </div>
    </form>
    <p class="login__foot">cosmos · {{ app()->environment() }}</p>
</div>
