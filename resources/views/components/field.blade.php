{{--
    One labelled form field with its hint and error, linked for screen readers.
    <x-field name="email" label="Email" type="email" id="lead-email" autocomplete="email" required />
    type: text, email, tel, number, date, select (pass :options="['value' => 'Label']"), textarea.
    Keeps the typed value after a failed submit. Other attributes go on the control.
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'hint' => null,
    'optional' => false,
    'full' => false,
    'options' => [],
])

@php
    $id = $attributes->get('id', 'field-'.$name);
    $error = $errors->first($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
    $value = old($name, $attributes->get('value'));
    $control = $attributes->except(['id', 'value', 'class'])->merge([
        'id' => $id,
        'name' => $name,
        'class' => 'field__control',
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ]);
@endphp

<div @class(['field', 'field--full' => $full, $attributes->get('class')])>
    <label class="field__label" for="{{ $id }}">
        {{ $label }}@if ($optional) <span class="field__optional">(optional)</span>@endif
    </label>
    @if ($hint)
        <p class="field__hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif

    @if ($type === 'select')
        <select {{ $control }}>
            @foreach ($options as $optionValue => $optionLabel)
                @if (is_array($optionLabel))
                    <optgroup label="{{ $optionValue }}">
                        @foreach ($optionLabel as $groupValue => $groupLabel)
                            <option value="{{ $groupValue }}" @selected((string) $value === (string) $groupValue)>{{ $groupLabel }}</option>
                        @endforeach
                    </optgroup>
                @else
                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                @endif
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea {{ $control->merge(['rows' => 4]) }}>{{ $value }}</textarea>
    @else
        <input type="{{ $type }}" value="{{ $value }}" {{ $control }}>
    @endif

    @if ($error)
        <p class="field__error" id="{{ $id }}-error">{{ $error }}</p>
    @endif
</div>
