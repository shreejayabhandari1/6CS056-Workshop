
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="w-full max-w-3xl mx-auto bg-white
            border border-gray-200 rounded-xl shadow-sm
            p-5 sm:p-8">

    <h1 class="text-2xl font-bold mb-6">
        Edit Student
    </h1>

    <form action="{{ route('students.update', $student) }}" method="POST">

        @method('PUT')

        @include('students._form')

    </form>

</div>

@endsection
