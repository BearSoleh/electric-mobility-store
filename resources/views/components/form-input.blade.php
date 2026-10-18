@props(['name', 'label', 'type' => 'text', 'autocomplete' => null, 'hint' => null, 'value' => null, 'required' => false])
@php
    $fieldValue = $type === 'password' ? '' : old($name, $value);
    $fieldValue = is_scalar($fieldValue) ? $fieldValue : '';
@endphp
<div class="form-field">
    <label for="{{ $name }}">{{ $label }}</label>
    <div class="input-wrap">
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $fieldValue }}" {{ $attributes }} @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif @required($required) aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" @if($errors->has($name)) aria-describedby="{{ $name }}-error" @elseif($hint) aria-describedby="{{ $name }}-hint" @endif>
        @if($type === 'password')
            <button class="password-toggle" type="button" data-password-toggle="{{ $name }}" data-label="{{ strtolower($label) }}" aria-label="Show {{ strtolower($label) }}" aria-controls="{{ $name }}" aria-pressed="false">Show</button>
        @endif
    </div>
    @if($hint)<p class="field-hint" id="{{ $name }}-hint">{{ $hint }}</p>@endif
    @error($name)<p class="field-error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
