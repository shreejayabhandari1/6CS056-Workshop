
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="w-full max-w-3xl mx-auto bg-white
            border border-gray-200 rounded-xl shadow-sm
            p-5 sm:p-8">

    <h1 class="text-2xl font-bold mb-6">
        Edit Course
    </h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">

        @method('PUT')

        @include('courses._form')

    </form>

</div>

@endsection
