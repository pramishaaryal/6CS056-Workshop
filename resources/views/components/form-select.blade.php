@props(['label' => null, 'name', 'id' => null])

@php
    $selectId = $id ?? $name;
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $selectId }}" class="mb-1.5 block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200']) }}
    >
        {{ $slot }}
    </select>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
