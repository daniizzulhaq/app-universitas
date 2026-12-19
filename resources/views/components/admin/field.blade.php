@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'help' => null,
    'required' => false,
    'options' => [],
    'placeholder' => null,
    'rows' => 4,
    'empty' => null,
])

@php
    $id = 'f_'.str_replace(['[', ']', '.'], '_', $name);
    $current = old($name, $value instanceof \DateTimeInterface
        ? $value->format($type === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d')
        : $value);
    $invalid = $errors->has($name);
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>
    @endif

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}" @required($required)
                  @class(['form-control', '!border-red-400' => $invalid]) {{ $attributes->except('class') }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required) @class(['form-control', '!border-red-400' => $invalid]) {{ $attributes->except('class') }}>
            @if ($empty !== null)
                <option value="">{{ $empty }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" placeholder="{{ $placeholder }}" @required($required)
               @class(['form-control', '!border-red-400' => $invalid]) {{ $attributes->except('class') }}>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @else
        @if ($help)
            <p class="mt-1 text-xs text-slate-500">{{ $help }}</p>
        @endif
    @enderror
</div>
