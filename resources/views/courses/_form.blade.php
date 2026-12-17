
@csrf

<x-form-input
    name="name"
    label="Course name"
    :value="$course->name ?? ''"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description ?? ''"
/>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <x-form-input
        name="duration"
        label="Duration (weeks)"
        type="number"
        min="1"
        :value="$course->duration ?? ''"
    />

    <x-form-input
        name="fee"
        label="Fee"
        type="number"
        min="0"
        step="0.01"
        :value="$course->fee ?? ''"
    />

    <x-form-select
        name="difficulty"
        label="Difficulty"
        :options="['Easy', 'Medium', 'Hard']"
        :value="$course->difficulty ?? ''"
    />

</div>

<div class="flex items-center gap-2 mb-6">

    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="w-4 h-4 accent-blue-600"
        @checked(old('is_active', $course->is_active ?? true))
    >

    <label for="is_active" class="text-sm text-gray-700">
        Currently offered (active)
    </label>

</div>

<div class="flex flex-wrap gap-3">

    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700
                   text-white px-5 py-2 rounded-md cursor-pointer">
        Save
    </button>

    <a href="{{ route('courses.index') }}"
       class="bg-gray-100 hover:bg-gray-200
              text-gray-700 px-5 py-2 rounded-md">
        Cancel
    </a>

</div>
