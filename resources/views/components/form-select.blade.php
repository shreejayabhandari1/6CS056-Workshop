
@props([
    'name',
    'label',
    'options' => [],
    'value' => ''
])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block mb-2 text-sm font-medium text-gray-700">

        {{ $label }}

    </label>

    <select
        name="{{ $name }}"
        id="{{ $name }}"

        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2',
            'focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200',
            'border-gray-300' => !$errors->has($name),
            'border-red-500' => $errors->has($name),
        ]) }}
    >

        <option value="">-- Select --</option>

        @foreach ($options as $option)

            <option value="{{ $option }}"
                @selected(old($name, $value) == $option)>

                {{ $option }}

            </option>

        @endforeach

    </select>

    @error($name)

        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>

    @enderror

</div>
