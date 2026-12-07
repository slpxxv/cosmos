@php($section = $block->getSection())
<form id="config-form" class="settings" method="post" action="{{ $block->getAction() }}" novalidate>
    @csrf
    <h2 class="settings__title">{{ $section->label }}</h2>
    @foreach ($section->groups as $group)
        <section class="fieldset{{ $group->expanded ? '' : ' is-collapsed' }}" data-collapsible="config.{{ $section->id }}.{{ $group->id }}">
            <button type="button" class="fieldset__head" data-collapsible-toggle>
                <svg class="fieldset__caret" aria-hidden="true"><use href="#i-caret"/></svg>
                <span>{{ $group->label }}</span>
            </button>
            <div class="fieldset__body">
                @if ($group->comment)
                    <p class="fieldset__comment">{{ $group->comment }}</p>
                @endif
                @foreach ($group->fields as $field)
                    @php($id = $block->inputId($group, $field))
                    @php($inherits = $block->inherits($field))
                    <div class="setting" @if ($field->depends) data-depends='@json($block->getDepends($group, $field))' @endif>
                        <div class="setting__label">
                            <label for="{{ $id }}">{{ $field->label }}</label>
                            <code class="setting__path" title="{{ __('Setting path') }}">{{ $field->path }}</code>
                        </div>
                        <div class="setting__control">
                            {!! $block->renderField($group, $field) !!}
                            @error($block->errorKey($group, $field))
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                            @if ($field->comment)
                                <span class="field__comment">{{ $field->comment }}</span>
                            @endif
                        </div>
                        <div class="setting__inherit">
                            <label class="check" title="{{ __('Default') }}: {{ $block->getDefault($field) ?: '—' }}">
                                <input type="checkbox" name="inherit[{{ $group->id }}][{{ $field->id }}]" value="1" data-inherit="{{ $id }}" @checked($inherits)>
                                <span>{{ __('Use default') }}</span>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</form>
