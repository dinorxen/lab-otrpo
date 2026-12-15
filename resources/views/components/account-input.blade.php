@props(['label', 'name', 'id' => null, 'type' => 'text', 'value' => null, 'errorBag' => 'default', 'hint' => null])

@php
    $id ??= $name;
    $error = $errors->getBag($errorBag)->first($name);
    $description = trim(($hint ? "$id-hint" : '').($error ? " $id-error" : ''));
@endphp

<div>
    <label class="form-label fw-semibold" for="{{ $id }}">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
           @if ($value !== null && $type !== 'password') value="{{ $value }}" @endif
           @if ($description) aria-describedby="{{ $description }}" @endif
           @if ($error) aria-invalid="true" @endif
           {{ $attributes->class(['form-control', 'is-invalid' => $error !== '']) }}>
    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
    @if ($error)
        <div class="invalid-feedback" id="{{ $id }}-error">{{ $error }}</div>
    @endif
</div>
