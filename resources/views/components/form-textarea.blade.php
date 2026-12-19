@props(['label' => null, 'name', 'id' => null, 'value' => null, 'rows' => 4])

@php
    $textareaId = $id ?? $name;
    $textareaValue = $value ?? old($name);
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $textareaId }}" class="mb-1.5 block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200']) }}
    >{{ $textareaValue }}</textarea>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
