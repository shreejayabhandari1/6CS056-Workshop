
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block mb-2 text-sm font-medium text-gray-700">

        {{ $label }}

    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"

        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2',
            'focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200',
            'border-gray-300' => !$errors->has($name),
            'border-red-500' => $errors->has($name),
        ]) }}
    >

    @error($name)

        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>

    @enderror

</div>
