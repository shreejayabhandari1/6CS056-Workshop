
@csrf

<x-form-input
    name="name"
    label="Full name"
    :value="$student->name ?? ''"
/>

<x-form-input
    name="email"
    label="Email"
    type="email"
    :value="$student->email ?? ''"
/>

<x-form-input
    name="phone"
    label="Phone"
    :value="$student->phone ?? ''"
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="$student->address ?? ''"
/>

<x-form-input
    name="date_of_birth"
    label="Date of birth"
    type="date"
    :value="isset($student) ? $student->date_of_birth?->format('Y-m-d') : ''"
/>

<div class="flex flex-wrap gap-3 mt-6">

    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700
                   text-white px-5 py-2 rounded-md cursor-pointer">
        Save
    </button>

    <a href="{{ route('students.index') }}"
       class="bg-gray-100 hover:bg-gray-200
              text-gray-700 px-5 py-2 rounded-md">
        Cancel
    </a>

</div>
