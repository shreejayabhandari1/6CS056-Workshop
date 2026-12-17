
@extends('layouts.app')

@section('title', $student->name)

@section('content')

<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">
        {{ $student->name }}
    </h1>

    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-5 sm:p-8">

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

            @foreach ([
                'Email' => $student->email,
                'Phone' => $student->phone,
                'Address' => $student->address,
                'Date of birth' => $student->date_of_birth?->format('d M Y'),
                'Created' => $student->created_at,
                'Updated' => $student->updated_at,
            ] as $label => $value)

                <div>

                    <dt class="text-sm text-gray-500">
                        {{ $label }}
                    </dt>

                    <dd class="mt-1 font-medium text-gray-900 break-words">
                        {{ $value }}
                    </dd>

                </div>

            @endforeach

        </dl>

        <div class="flex flex-wrap gap-3 mt-8">

            <a href="{{ route('students.edit', $student) }}"
               class="bg-blue-600 hover:bg-blue-700
                      text-white px-4 py-2 rounded-md">
                Edit
            </a>

            <a href="{{ route('students.index') }}"
               class="bg-gray-100 hover:bg-gray-200
                      px-4 py-2 rounded-md">
                Back
            </a>

        </div>

    </div>

</div>

@endsection
